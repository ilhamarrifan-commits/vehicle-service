<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Models\Vehicle;

Route::get('/vehicles', function () {
    return response()->json([
        'message' => 'List data kendaraan',
        'data' => Vehicle::all()
    ]);
});

Route::get('/vehicles/{id}', function ($id) {
    $vehicle = Vehicle::find($id);

    if (!$vehicle) {
        return response()->json([
            'message' => 'Kendaraan tidak ditemukan'
        ], 404);
    }

    return response()->json([
        'message' => 'Detail data kendaraan',
        'data' => $vehicle
    ]);
});

Route::post('/vehicles', function (Request $request) {
    $vehicle = Vehicle::create([
        'brand' => $request->brand,
        'model' => $request->model,
        'year' => $request->year,
        'price' => $request->price,
        'status' => $request->status ?? 'available',
    ]);

    return response()->json([
        'message' => 'Kendaraan berhasil ditambahkan',
        'data' => $vehicle
    ], 201);
});

Route::put('/vehicles/{id}/book', function ($id) {
    $vehicle = Vehicle::find($id);

    if (!$vehicle) {
        return response()->json([
            'message' => 'Kendaraan tidak ditemukan'
        ], 404);
    }

    if ($vehicle->status === 'booked') {
        return response()->json([
            'message' => 'Kendaraan sudah dibooking',
            'data' => $vehicle
        ], 400);
    }

    $vehicle->status = 'booked';
    $vehicle->save();

    return response()->json([
        'message' => 'Status kendaraan berhasil diubah menjadi booked',
        'data' => $vehicle
    ]);
});

Route::put('/vehicles/{id}/available', function ($id) {
    $vehicle = Vehicle::find($id);

    if (!$vehicle) {
        return response()->json([
            'message' => 'Kendaraan tidak ditemukan'
        ], 404);
    }

    $vehicle->status = 'available';
    $vehicle->save();

    return response()->json([
        'message' => 'Status kendaraan berhasil diubah menjadi available',
        'data' => $vehicle
    ]);
});