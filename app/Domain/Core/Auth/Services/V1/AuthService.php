<?php

namespace App\Domain\Core\Auth\Services\V1;

use App\Enums\User\RoleEnum;
use App\Enums\Shared\StatusEnum;
use App\Domain\Core\Auth\DTOs\CompanyRegisterDTO;
use App\Domain\Core\Auth\DTOs\LocationDTO;
use App\Domain\Core\Auth\DTOs\LoginDTO;
use App\Domain\Core\Auth\DTOs\RegisterDTO;
use App\Domain\Core\Auth\DTOs\TechnicalRegisterDTO;
use App\Domain\Core\Auth\DTOs\UpdateProfileDTO;
use App\Domain\Core\Notifications\Services\V1\AdminNotificationService;
use App\Domain\Core\Shared\Services\V1\SharedService;

use App\Models\ShiftTime\ShiftTimeRepository;
use App\Models\User\UserRepository;
use App\Settings\GeneralSettings;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AuthService
{

    public function __construct(
        private UserRepository $userRepository,
        private ShiftTimeRepository $shiftTimeRepository,
        private SharedService $sharedService,
        private GeneralSettings $settings,
    ) {}



    public function checkPhone(string $phone): bool
    {
        $otp_resend_duration = $this->settings->otp_resend_duration ?? 60;
        $user = $this->userRepository->findByPhone($phone)->first();
        if ($user) {
            if ($user->otp_expire_at && $user->otp_expire_at > now()->subMinutes($otp_resend_duration ?? 60)) {
                throw new \Exception(getLogicLang('wait_before_resend_otp'));
            }
            $this->userRepository->adminUpdate($user, [
                'otp' => 1234,
                'otp_expire_at' => now()->addMinutes(config('auth.otp_expiry_minutes', 5)),
            ]);
            return true;
        }
        return false;
    }

    public function login(LoginDTO $data)
    {
        DB::beginTransaction();
        $user = $this->userRepository->findByPhone($data->phone)->first();
        if (!$user) {
            throw new \Exception(getLogicLang('user_not_found'));
        }
        if ($user->otp !== $data->otp) {
            throw new \Exception(getLogicLang('invalid_otp'));
        }
        if (!$user->otp_expire_at || Carbon::parse($user->otp_expire_at)->lt(now())) {
            throw new \Exception(getLogicLang('otp_expired'));
        }
        // if the user is technical and not approved, throw an exception

        $this->userRepository->adminUpdate($user, [
            'otp' => null,
            'otp_expire_at' => null,
            'fcm_token' => $data->fcm_token,
        ]);
       
        $token = $user->createToken('auth_token')->plainTextToken;
        $user->token = $token;
        DB::commit();
        return $user;
    }


    public function register(RegisterDTO $data)
    {
        DB::beginTransaction();
        $user = $this->userRepository->create([
            'name' => $data->name,
            'email' => $data->email,
            'phone' => $data->phone,
            'city_id' => $data->city_id,
            'fcm_token' => $data->fcm_token,
            "type" => RoleEnum::CLIENT->value,
            "otp" => 1234,
            "otp_expire_at" => now()->addMinutes(config('auth.otp_expiry_minutes', 5)),
        ]);
        if ($data->image) {
            $user->addMedia($data->image)->toMediaCollection('profile');
        }
        DB::commit();
        return $user;
    }

    public function technicalRegister(TechnicalRegisterDTO $data)
    {
        DB::beginTransaction();
        $user = $this->userRepository->create([
            'name' => $data->name,
            'email' => $data->email,
            'phone' => $data->phone,
            'city_id' => $data->city_id,
            'fcm_token' => $data->fcm_token,
            // 'type' => RoleEnum::TECHNICAL->value,
            'lat' => $data->lat,
            'long' => $data->long,
            'location' => $data->location,
            'is_active' => 0,
        ]);
        // store image
        if ($data->image) {
            $user->addMedia($data->image)->toMediaCollection('profile');
        }
        if ($data->work_permit_photo) {
            $user->addMedia($data->work_permit_photo)->toMediaCollection('work_permit');
        }
        if ($data->identity_photo) {
            $user->addMedia($data->identity_photo)->toMediaCollection('identity');
        }
        if ($data->works_photos && is_array($data->works_photos)) {
            $worksPhotosPaths = [];
            foreach ($data->works_photos as $photo) {
                $media = $user->addMedia($photo)->toMediaCollection('works_photos');
                $worksPhotosPaths[] = $media->getUrl();
            }
        }
        $this->userRepository->createRelatedDataOfTechnical($user, $data);
        $this->shiftTimeRepository->adminUpdateOrCreate($user, $data);


        // Notify admins about new technician registration
        AdminNotificationService::notify(
            title: 'طلب تسجيل فني جديد',
            body: "فني {$user->name} قام بتسجيل حسابه وينتظر الموافقة",
            actionUrl: url("/admin/technicians/{$user->technician->id}"),
            actionLabel: 'مراجعة الطلب',
            actionIcon: 'heroicon-o-user-circle'
        );

        DB::commit();
        return true;
    }





    public function logout()
    {
        $user = Auth::user();
        if (!$user) {
            throw new \Exception(getLogicLang('user_not_found'));
        }
        $user->tokens()->delete();
        return true;
    }

    public function canDeleteAccount()
    {
        /** @var \App\Models\User\User $user */
        $user = Auth::user();
        if (!$user) {
            throw new \Exception(getLogicLang('user_not_found'));
        }

        // Define statuses that prevent deletion
        $activeStatuses = [
            StatusEnum::ON_THE_WAY->value,
            StatusEnum::RECEIVEING->value,
            StatusEnum::IN_DELIVERY->value,
            StatusEnum::PENDING->value,
        ];

        // Check for active orders
        $hasActiveOrders = $user->orders()
            ->whereIn('status', $activeStatuses)
            ->exists();

        if ($hasActiveOrders) {
            return false;
        }

        $hasActiveReservations = $user->reservations()
            ->whereIn('status', $activeStatuses)
            ->exists();

        if ($hasActiveReservations) {
            return false;
        }


        return true;
    }

    public function deleteAccount()
    {
        /** @var \App\Models\User\User $user */
        $user = Auth::user();
        if (!$user) {
            throw new \Exception(getLogicLang('user_not_found'));
        }

        if (!$this->canDeleteAccount()) {
            throw new \Exception(getLogicLang('cannot_delete_account_with_active_orders'));
        }

        DB::beginTransaction();
        try {
            // Delete all tokens
            $user->tokens()->delete();

            // force delete the user
            $user->forceDelete();

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    public function updateLocation(LocationDTO $data)
    {
        $user = Auth::user();
        $this->userRepository->adminUpdate($user, [
            'lat' => $data->lat,
            'long' => $data->long,
            'location' => $data->location,
        ]);
        
        $this->sharedService->updateUserZone($user);
    }

    public function getProfile()
    {
        $user = Auth::user();
        if (!$user) {
            throw new \Exception(getLogicLang('user_not_found'));
        }

        /** @var \App\Models\User\User $user */
        return $user->load(['city', 'media']);
    }

    public function updateProfile(UpdateProfileDTO $data)
    {
        /** @var \App\Models\User\User|null $user */
        $user = Auth::user();

        if (!$user) {
            throw new \Exception(getLogicLang('user_not_found'));
        }

        return DB::transaction(function () use ($user, $data) {
            // Build update payload from non-null fields
            $updateData = array_filter([
                'name' => $data->name,
                'email'      => $data->email,
                'phone'      => $data->phone,
                'city_id'    => $data->city_id,
            ], static fn($value) => !is_null($value));

            if (!empty($updateData)) {
                $this->userRepository->adminUpdate($user, $updateData);
            }

            // Handle profile image
            if ($data->image) {
                $user->clearMediaCollection('profile');
                $user->addMedia($data->image)->toMediaCollection('profile');
            }

            // Handle works_photos only for technical users (type 3)
         

            $user->refresh();

            return $user->load(['city', 'media']);
        });
    }

   
}
