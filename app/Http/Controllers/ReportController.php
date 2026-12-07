<?php

namespace App\Http\Controllers;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private const SHORT = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    private const FULL = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

    public function index(Request $request)
    {
        $request->validate(['year' => 'nullable|integer|min:2000|max:2100']);

        $user = $request->user();
        $year = (int) ($request->year ?? now()->year);

        $first = $user->transactions()->min('transaction_date');
        $firstYear = $first ? Carbon::parse($first)->year : now()->year;
        $years = range(max(now()->year, $year), min($firstYear, $year));

        $data = $this->aggregate($user, $year);
        $prev = $this->aggregate($user, $year - 1);

        $data['labels'] = self::SHORT;
        $data['full'] = self::FULL;
        $data['year'] = $year;
        $data['prev'] = ['year' => $year - 1, 'income' => $prev['income'], 'expense' => $prev['expense']];

        $hasData = array_sum($data['income']) + array_sum($data['expense']) > 0;

        return view('reports.index', compact('year', 'years', 'data', 'hasData'));
    }

    /** Rekap 12 bulan: pemasukan, pengeluaran, tabungan, bucket, dan per kategori. */
    private function aggregate(User $user, int $year): array
    {
        $cats = $user->categories()->get()->keyBy('id');
        $tx = $user->transactions()
            ->whereBetween('transaction_date', ["$year-01-01", "$year-12-31"])
            ->get(['category_id', 'type', 'amount', 'transaction_date']);

        $zero = fn () => array_fill(0, 12, 0.0);
        $out = [
            'income' => $zero(),
            'expense' => $zero(),
            'savings' => $zero(),
            'buckets' => ['needs' => $zero(), 'wants' => $zero(), 'savings' => $zero(), 'debt' => $zero()],
            'categories' => ['income' => [], 'expense' => []],
        ];

        foreach ($tx as $t) {
            $m = $t->transaction_date->month - 1;
            $amount = (float) $t->amount;
            $cat = $cats[$t->category_id] ?? null;

            $out[$t->type][$m] += $amount;

            if ($t->type === 'expense' && $cat && $cat->bucket) {
                $out['buckets'][$cat->bucket][$m] += $amount;
                if ($cat->bucket === 'savings') {
                    $out['savings'][$m] += $amount;
                }
            }

            if ($cat) {
                $out['categories'][$t->type][$cat->id] ??= [
                    'id' => $cat->id, 'name' => $cat->name, 'color' => $cat->color,
                    'bucket' => $cat->bucket, 'monthly' => $zero(),
                ];
                $out['categories'][$t->type][$cat->id]['monthly'][$m] += $amount;
            }
        }

        $out['categories']['income'] = array_values($out['categories']['income']);
        $out['categories']['expense'] = array_values($out['categories']['expense']);

        return $out;
    }
}