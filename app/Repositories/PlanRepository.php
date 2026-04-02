<?php
namespace App\Repositories;

use Abedin\Maker\Repositories\Repository;
use App\Models\Plan;

class PlanRepository extends Repository
{
    public static function model()
    {
        return Plan::class;
    }

    public static function storeByRequest($request)
    {
        return self::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'duration' => $request->duration,
            'status' => $request->status ? 1 : 0,
        ]);
    }

    public static function updateByRequest($plan, $request)
    {
        $plan->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'duration' => $request->duration,
            'status' => $request->status ? 1 : 0,
        ]);
        return $plan;
    }
}