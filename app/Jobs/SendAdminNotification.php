<?php

namespace App\Jobs;

use App\Models\Admin\Admin;
use App\Notifications\AdminDatabaseNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SendAdminNotification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $title,
        public string $body,
        public ?string $actionUrl = null,
        public ?string $actionLabel = null,
        public ?string $actionIcon = 'heroicon-o-eye',
        public ?string $model = null,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Get all active admins
        $admins = Admin::active()->get();

        // Only admins allowed to list the model are notified. Shield names permissions
        // "ViewAny:Model" in this project (config/filament-shield.php: pascal case, ":" separator)
        $permission = $this->model ? 'ViewAny:'.class_basename($this->model) : null;

        // Send notification to each admin if they have permission
        foreach ($admins as $admin) {
            if ($permission && ! $admin->can($permission)) {
                continue;
            }

            $admin->notify(new AdminDatabaseNotification(
                title: $this->title,
                body: $this->body,
                actionUrl: $this->actionUrl,
                actionLabel: $this->actionLabel,
                actionIcon: $this->actionIcon,
            ));
        }
    }
}
