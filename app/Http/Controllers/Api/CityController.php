<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCityRequest;
use App\Http\Requests\UpdateCityRequest;
use App\Http\Resources\CityResource;
use App\Models\City;
use App\Models\Province;

class CityController extends Controller
{
    public function index()
    {
        $cities = City::orderBy('code')->paginate(10);
        return CityResource::collection($cities);
    }

    public function byProvince(Province $province)
    {
        $cities = $province->cities()->orderBy('code')->paginate(10);
        return CityResource::collection($cities);
    }

    public function store(StoreCityRequest $request)
    {
        $city = City::create($request->validated());
        return (new CityResource($city))->response()->setStatusCode(201);
    }

    public function show(City $city)
    {
        $city->load('province');
        return new CityResource($city);
    }

    public function update(UpdateCityRequest $request, City $city)
    {
        $city->update($request->validated());
        return new CityResource($city);
    }

    public function destroy(City $city)
    {
        abort_if($city->districts()->exists(), 409, 'City still has districts.');
        $city->delete();
        return response()->noContent();
    }

    public function restore(int $id)
    {
        $city = City::onlyTrashed()->findOrFail($id);

        // Cek apakah provinsi induknya masih aktif (tidak sedang terhapus)
        $province = Province::withTrashed()->find($city->province_id);
        if (! $province || $province->trashed()) {
            return response()->json(['message' => 'Province is deleted.'], 409);
        }

        $city->restore();

        return new CityResource($city);
    }
}