<?php
namespace App\Domain\Core\Rating\Service;

use Illuminate\Support\Facades\DB;
use App\Models\User\UserRepository;
use App\Models\Order\OrderRepository;
use App\Models\Rating\RatingRepository;
use App\Models\Reservation\ReservationRepository;

class  RatingService {

    public function __construct(
        private  RatingRepository $ratingRepository,
        private  ReservationRepository $reservationRepository,
        private  OrderRepository $orderRepository,
        private  UserRepository $userRepository,
    ) {
    }

    public function rateUser($ratingDTO) {
        $user = auth()->user();
        DB::beginTransaction();
        $reservation = $this->getReservationBasedOnType($ratingDTO);
        $rating = $this->ratingRepository->create([
            'user_id' => $user->id,
            'rateable_id' => $ratingDTO->rateable_id,
            'rateable_type' => get_class($reservation),
            'rated_user_id' => $ratingDTO->rated_user_id,
            'rating' => $ratingDTO->rating,
            'comment' => $ratingDTO->comment,
        ]);
        // update average rating of rated user
        $ratedUser = $this->userRepository->find($ratingDTO->rated_user_id);
        $averageRatingData = $this->ratingRepository->getAverageRatingAndCountForUser($ratedUser->id);
        // تأكد أن المتوسط بين 1 و 5 فقط
        $averageRating = max(1, min(5, round($averageRatingData->average)));
        $this->userRepository->update($ratedUser, [
            'average_rating' => $averageRating, 
            'ratings_count' => $averageRatingData->total,
        ]);
        DB::commit();
        return $rating->load('user', 'ratedUser');
    }

    public function getReservationBasedOnType($ratingDTO) {
        if ($ratingDTO->type == 2) {
            $reservation = $this->reservationRepository->find($ratingDTO->rateable_id);
        } else {
            $reservation = $this->orderRepository->find($ratingDTO->rateable_id);
        }
        return $reservation;
    }

    public function userRatings($id) {
        $user = $this->userRepository->find($id);
        $rating = $this->ratingRepository->adminShowUserRatings($user);
        $ratingStats = $this->ratingRepository->adminShowUserRatingsStats($user);
        // تحويل المفاتيح لأسماء
        $words = [
            1 => 'one',
            2 => 'two',
            3 => 'three',
            4 => 'four',
            5 => 'five',
        ];
        $converted = [];
        foreach ($ratingStats as $key => $value) {
            $converted[$words[$key] ?? $key] = $value;
        }
        return ["user" => $user, "ratings" => $rating, "ratings_count" => $rating->total(), "rating_stats" => $converted];
    }








}
