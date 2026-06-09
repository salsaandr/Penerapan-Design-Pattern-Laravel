<?php

namespace App\Http\Controllers;

use App\Models\FoodOrder;
use App\DesignPatterns\State\PendingState;
use App\DesignPatterns\State\DiprosesState;
use App\DesignPatterns\State\DikirimState;
use App\DesignPatterns\State\SelesaiState;
use App\DesignPatterns\State\Order;
use Illuminate\Http\Request;

class FoodOrderStateController extends Controller
{
    public function index()
    {
        $orders = FoodOrder::all();

        return view('state.index', compact('orders'));
    }

    private function resolveState(string $status)
    {
        return match ($status) {
            'pending' => new PendingState(),
            'diproses' => new DiprosesState(),
            'dikirim' => new DikirimState(),
            'selesai' => new SelesaiState(),
            default => new PendingState(),
        };
    }

    public function next(FoodOrder $order)
    {
        $state = $this->resolveState($order->status);

        $context = new Order($state);

        $context->nextState();

        $order->status = strtolower($context->getStatus());
        $order->save();

        return redirect()->back();
    }

    public function create()
    {
        return view('state.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255'
        ]);

        FoodOrder::create([
            'customer_name' => $request->customer_name,
            'status' => 'pending'
        ]);

        return redirect('/state');
    }
}