<?php

namespace App\Console\Commands;

use App\Models\Loan;
use Illuminate\Console\Command;

class BackfillLoanInstallments extends Command
{
    protected $signature = 'loans:backfill-installments';
    protected $description = 'বর্তমান active/overdue ঋণের জন্য installment schedule তৈরি করে';

    public function handle()
    {
        $loans = Loan::whereIn('status', ['active', 'overdue'])
            ->whereDoesntHave('installments')
            ->get();

        foreach ($loans as $loan) {
            $loan->generateInstallments();

            $paid = (float) $loan->paid_amount;
            if ($paid > 0) {
                foreach ($loan->installments()->orderBy('installment_no')->get() as $installment) {
                    if ($paid <= 0) break;
                    $apply = min($paid, $installment->amount);
                    $installment->update([
                        'paid_amount' => $apply,
                        'status'      => $apply >= $installment->amount ? 'paid' : 'partial',
                        'paid_date'   => $apply >= $installment->amount ? now()->toDateString() : null,
                    ]);
                    $paid -= $apply;
                }
            }
        }

        $this->info("{$loans->count()} টি ঋণের জন্য installment schedule তৈরি হয়েছে।");
    }
}
