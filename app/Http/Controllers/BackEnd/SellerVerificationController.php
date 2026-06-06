<?php

namespace App\Http\Controllers\BackEnd;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SellerVerificationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->input('status', 'pending');

        $sellers = Seller::with('seller_info')
            ->where('verification_status', $status)
            ->when($request->filled('info'), function ($query) use ($request) {
                $search = $request->input('info');
                $query->where(function ($q) use ($search) {
                    $q->where('username', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%');
                });
            })
            ->orderByDesc('verification_submitted_at')
            ->paginate(15);

        return view('backend.seller-verifications.index', compact('sellers', 'status'));
    }

    public function download($id)
    {
        $seller = Seller::findOrFail($id);

        abort_if(empty($seller->verification_document), 404);

        $path = 'seller-verifications/' . $seller->verification_document;
        abort_unless(Storage::disk('local')->exists($path), 404);

        return Storage::disk('local')->download($path);
    }

    public function approve($id)
    {
        $seller = Seller::findOrFail($id);
        $seller->verification_status = 'verified';
        $seller->verified_at = now();
        $seller->verification_note = null;
        $seller->save();

        return redirect()->back()->with('success', 'Seller has been verified.');
    }

    public function reject(Request $request, $id)
    {
        $request->validate(['verification_note' => 'nullable|max:500']);

        $seller = Seller::findOrFail($id);
        $seller->verification_status = 'rejected';
        $seller->verified_at = null;
        $seller->verification_note = $request->verification_note;
        $seller->save();

        return redirect()->back()->with('success', 'Seller verification has been rejected.');
    }
}
