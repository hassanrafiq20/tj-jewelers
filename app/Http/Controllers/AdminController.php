<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Order;
use App\Models\ContactMessage;
use App\Models\SellRequest;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    // Login View
    public function login()
    {
        if (session('is_admin')) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    // Authenticate
    public function authenticate(Request $request)
    {
        $request->validate([
            'password' => 'required'
        ]);

        if ($request->password === 'admin123') {
            session(['is_admin' => true]);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['password' => 'Invalid password']);
    }

    // Logout
    public function logout()
    {
        session()->forget('is_admin');
        return redirect()->route('admin.login');
    }

    // Dashboard
    public function dashboard()
    {
        if (!session('is_admin')) return redirect()->route('admin.login');

        $stats = [
            'orders_count' => Order::count(),
            'revenue' => Order::sum('total_amount'),
            'messages_count' => ContactMessage::count(),
            'products_count' => Product::count(),
        ];
        
        $recentOrders = Order::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }

    // Orders
    public function orders()
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        
        $orders = Order::latest()->get();
        return view('admin.orders.index', compact('orders'));
    }
    
    // Order Detail
    public function showOrder(Order $order)
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        return view('admin.orders.show', compact('order'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $request->validate(['status' => 'required|in:pending,processing,completed,cancelled']);
        $order->update(['status' => $request->status]);
        return back()->with('success', 'Order status updated successfully!');
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $request->validate(['payment_status' => 'required|in:pending,paid,refunded']);
        $order->update(['payment_status' => $request->payment_status]);
        return back()->with('success', 'Payment status updated successfully!');
    }

    // Messages
    public function messages()
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        
        $messages = ContactMessage::latest()->get();
        return view('admin.messages.index', compact('messages'));
    }

    // Sell Requests
    public function sellRequests()
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $requests = SellRequest::latest()->get();
        return view('admin.sell-requests.index', compact('requests'));
    }

    public function showSellRequest(SellRequest $sellRequest)
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        return view('admin.sell-requests.show', compact('sellRequest'));
    }

    public function updateSellRequestStatus(Request $request, SellRequest $sellRequest)
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        
        $request->validate([
            'status' => 'required|in:pending,reviewed,accepted,rejected'
        ]);

        $sellRequest->update(['status' => $request->status]);

        return back()->with('success', 'Status updated successfully!');
    }

    // --- Product Management Methods ---

    public function products()
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $products = Product::latest()->get();
        return view('admin.products.index', compact('products'));
    }

    public function createProduct()
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        return view('admin.products.create');
    }

    public function storeProduct(Request $request)
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'category' => 'required|string',
            'weight_g' => 'required|numeric',
            'purity' => 'required|string',
            'image' => 'required|url',
        ]);

        $validated['slug'] = Str::slug($request->name) . '-' . rand(100, 999);
        
        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Product added successfully!');
    }

    public function editProduct(Product $product)
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        return view('admin.products.edit', compact('product'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'category' => 'required|string',
            'weight_g' => 'required|numeric',
            'purity' => 'required|string',
            'image' => 'required|url',
        ]);

        if ($request->name !== $product->name) {
            $validated['slug'] = Str::slug($request->name) . '-' . rand(100, 999);
        }
        
        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function deleteProduct(Product $product)
    {
        if (!session('is_admin')) return redirect()->route('admin.login');
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }
}
