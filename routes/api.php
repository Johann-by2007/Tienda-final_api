<?php

use App\http\Controller\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;

Route::post('/checkout', [OrderController::class, 'checkout']);