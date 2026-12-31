<?php

namespace App\Livewire\Admin;

use App\Enums\OrderStatus;
use App\Enums\ResultStatus;
use App\Models\Document;
use App\Models\Order;
use App\Models\Participant;
use App\Models\TestResult;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public function render()
    {
        $paidRevenue = (float) Order::where('status', OrderStatus::PAID)->sum('amount_idr');

        return view('livewire.admin.dashboard', [
            'totalParticipants' => Participant::count(),
            'paidOrdersCount' => Order::where('status', OrderStatus::PAID)->count(),
            'pendingReviewsCount' => TestResult::whereIn('status', [ResultStatus::PENDING_REVIEW, ResultStatus::NEEDS_REVISION])->count(),
            'issuedDocumentsCount' => Document::count(),
            'paidRevenue' => $paidRevenue,
            'recentOrders' => Order::with(['participant', 'package'])->latest()->limit(6)->get(),
            'recentDocuments' => Document::with(['participant', 'signer'])->latest('issued_at')->limit(6)->get(),
        ]);
    }
}
