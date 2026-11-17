<?php

namespace App\Console\Commands;

use App\Models\Loan;
use App\Models\LoanInstallment;
use Illuminate\Console\Command;

class MarkOverdueInstallments extends Command
{
    protected $signature = 'loans:mark-overdue';
    protected $description = 'মেয়াদোত্তীর্ণ কিস্তি ও ঋণ status আপডেট করে';

    public function handle()
    {
        $overdue = LoanInstallment::whereIn('status', ['pending', 'partial'])
            ->whereDate('due_date', '<', now())
            ->get();

        foreach ($overdue as $installment) {
            $installment->update(['status' => 'overdue']);
        }
        $this->info("{$overdue->count()} টি কিস্তি overdue চিহ্নিত হয়েছে।");

        $loanIds = LoanInstallment::where('status', 'overdue')->distinct()->pluck('loan_id');

        $updated = Loan::whereIn('id', $loanIds)
            ->where('status', 'active')
            ->update(['status' => 'overdue']);
        $this->info("{$updated} টি ঋণ overdue status এ set হয়েছে।");
    }
}
