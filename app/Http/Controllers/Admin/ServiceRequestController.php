<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceRequest;
use Illuminate\Http\Request;

class ServiceRequestController extends Controller
{
    public function index()
    {
        $requests = ServiceRequest::with(['product', 'user'])->latest()->paginate(10);

        return view('admin.service_requests.index', compact('requests'));
    }

    public function updateStatus(Request $request, ServiceRequest $serviceRequest)
    {
        $data = $request->validate([
            'status' => 'required|in:pending,in_progress,completed,cancelled',
        ]);

        $serviceRequest->update($data);

        return back()->with('success', 'تم تحديث حالة الطلب بنجاح.');
    }

    public function destroy(ServiceRequest $serviceRequest)
    {
        $serviceRequest->delete();

        return back()->with('success', 'تم حذف الطلب بنجاح.');
    }
}