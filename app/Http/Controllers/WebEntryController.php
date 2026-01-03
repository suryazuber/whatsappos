<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\Sale;
use App\Models\Due;
use App\Models\Customer;
use App\Services\SaleService;
use App\Services\DueService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class WebEntryController extends Controller
{
    public function index()
    {
        $shops = Shop::all();
        
        $selectedShopId = request('shop_id', $shops->first()?->id);
        $selectedShop = $selectedShopId ? Shop::find($selectedShopId) : null;

        $recentSales = [];
        $pendingDues = [];

        if ($selectedShop) {
            $recentSales = Sale::where('shop_id', $selectedShop->id)
                ->with('customer')
                ->orderBy('created_at', 'desc')
                ->limit(10)
                ->get();

            $pendingDues = Due::where('shop_id', $selectedShop->id)
                ->with('customer')
                ->where('is_paid', false)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('entries', compact('shops', 'selectedShop', 'recentSales', 'pendingDues'));
    }

    public function storeSale(Request $request)
    {
        $request->validate([
            'shop_id' => 'required|exists:shops,id',
            'amount' => 'required|numeric|min:0.01',
            'payment_mode' => 'required|in:CASH,UPI,CARD,ONLINE',
            'type' => 'required|in:SALE,REFUND',
            'customer_name' => 'required|string|max:255',
            'customer_mobile' => 'required|string|max:20',
        ]);

        $customer = $this->getOrCreateCustomer($request->shop_id, $request->customer_name, $request->customer_mobile);
        
        Sale::create([
            'shop_id' => $request->shop_id,
            'customer_id' => $customer->id,
            'amount' => $request->amount,
            'type' => $request->type,
            'payment_mode' => $request->payment_mode,
            'sale_date' => Carbon::today(),
        ]);

        return back()->with('success', ucfirst(strtolower($request->type)) . ' recorded successfully!');
    }

    public function storeDue(Request $request)
    {
        $request->validate([
            'shop_id' => 'required|exists:shops,id',
            'customer_name' => 'required|string|max:255',
            'customer_mobile' => 'required|string|max:20',
            'amount' => 'required|numeric|min:0.01',
        ]);

        $customer = $this->getOrCreateCustomer($request->shop_id, $request->customer_name, $request->customer_mobile);

        Due::create([
            'shop_id' => $request->shop_id,
            'customer_id' => $customer->id,
            'customer_name' => $customer->name, // Keep for fallback
            'amount' => $request->amount,
            'is_paid' => false,
        ]);

        return back()->with('success', 'Due recorded successfully!');
    }

    private function getOrCreateCustomer($shopId, $name, $mobile)
    {
        return Customer::firstOrCreate(
            ['shop_id' => $shopId, 'mobile' => $mobile],
            ['name' => $name]
        );
    }

    public function markPaid(Due $due)
    {
        $due->update(['is_paid' => true]);
        return back()->with('success', 'Due marked as paid!');
    }
}
