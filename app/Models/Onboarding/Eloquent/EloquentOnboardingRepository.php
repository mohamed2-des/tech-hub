<?php

namespace App\Models\Onboarding\Eloquent;

use App\Models\Onboarding\Onboarding;
use App\Models\Onboarding\OnboardingRepository;
use App\Repositories\EloquentBaseRepository;

class EloquentOnboardingRepository extends EloquentBaseRepository implements OnboardingRepository
{
    public function getActiveOnboardings($type)
    {
        return $this->model
            ->active()
            ->byType($type)
            ->ordered()
            ->with('media')
            ->get();
    }

    public function adminIndex()
    {
        return $this->model
            ->orderBy('type')
            ->orderBy('order')
            ->with('media')
            ->get();
    }

    public function adminCreate($data)
    {
        // Get the next order number scoped by type
        $maxOrder = $this->model->where('type', $data['type'] ?? Onboarding::TYPE_CLIENT)->max('order') ?? 0;
        $data['order'] = $maxOrder + 1;

        return $this->model::create($data);
    }

    public function adminUpdate($model, $data)
    {
        $model->fill($data);
        $model->save();

        return $model;
    }

    public function adminDelete($model)
    {
        // Reorder remaining items after deletion
        $deletedOrder = $model->order;
        $model->delete();

        // Decrement order for all items after the deleted one
        $this->model
            ->where('order', '>', $deletedOrder)
            ->decrement('order');

        return true;
    }

    public function reorderOnboardings(array $orderedIds)
    {
        $typeCounters = [];

        // Update order for each item scoped by its type
        foreach ($orderedIds as $id) {
            $model = $this->model->find($id);
            if ($model) {
                $type = $model->type;
                $typeCounters[$type] = ($typeCounters[$type] ?? 0) + 1;

                $model->update(['order' => $typeCounters[$type]]);
            }
        }

        return true;
    }
}
