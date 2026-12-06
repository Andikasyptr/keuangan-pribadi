<?php

namespace App\Services;

use App\Models\User;
use Carbon\Carbon;

class FinancialCheckupService
{
    public function analyze(User $user, Carbon $month): array
    {
        $start = $month->copy()->startOfMonth();
        $end   = $month->copy()->endOfMonth();

        $income = (float) $user->transactions()->where('transactions.type', 'income')
            ->whereBetween('transactions.transaction_date', [$start, $end])->sum('amount');

        $raw = $user->transactions()
            ->join('categories', 'categories.id', '=', 'transactions.category_id')
            ->where('transactions.type', 'expense')
            ->whereBetween('transactions.transaction_date', [$start, $end])
            ->selectRaw('categories.bucket as bucket, SUM(transactions.amount) as total')
            ->groupBy('categories.bucket')->pluck('total', 'bucket');

        $b = [];
        foreach (['needs', 'wants', 'savings', 'debt'] as $k) {
            $b[$k] = (float) ($raw[$k] ?? 0);
        }
        $expense = array_sum($b);

        // Dana darurat: total tabungan bertanda dana darurat / rata-rata pengeluaran wajib 3 bulan terakhir
        $efSaved = (float) $user->goals()->where('is_emergency_fund', true)
            ->withSum('contributions as saved_amount', 'amount')->get()->sum('saved_amount');

        $essential3m = (float) $user->transactions()
            ->join('categories', 'categories.id', '=', 'transactions.category_id')
            ->where('transactions.type', 'expense')
            ->whereIn('categories.bucket', ['needs', 'debt'])
            ->whereBetween('transactions.transaction_date', [$month->copy()->subMonths(2)->startOfMonth(), $end])
            ->sum('transactions.amount');
        $monthlyEssential = $essential3m / 3;
        $efMonths = $monthlyEssential > 0 ? $efSaved / $monthlyEssential : 0;

        $result = [
            'month' => $month, 'income' => $income, 'expense' => $expense, 'buckets' => $b,
            'balance' => $income - $expense, 'has_data' => $income > 0,
            'ef_saved' => $efSaved, 'ef_months' => $efMonths, 'ef_target' => $monthlyEssential * 6,
            'monthly_essential' => $monthlyEssential,
            'targets' => [
                'needs' => $income * 0.5, 'wants' => $income * 0.3,
                'savings' => $income * 0.2, 'debt' => $income * 0.3,
            ],
            'indicators' => [], 'score' => 0,
        ];

        if ($income <= 0) {
            $result['grade'] = ['label' => 'Belum ada data', 'tone' => 'slate'];
            return $result;
        }

        $rate = fn ($v) => $v / $income;
        $pct  = fn ($r) => number_format($r * 100, 1, ',', '.') . '%';
        $ind  = [];

        $add = function (string $label, string $value, string $target, int $weight, float $ratio, array $advice) use (&$ind) {
            $ratio  = max(0, min(1, $ratio));
            $status = $ratio >= 0.8 ? 'good' : ($ratio >= 0.5 ? 'warn' : 'bad');
            $ind[] = [
                'label' => $label, 'value' => $value, 'target' => $target, 'weight' => $weight,
                'points' => round($ratio * $weight, 1), 'ratio' => $ratio, 'status' => $status,
                'advice' => $advice[$status],
            ];
        };

        // 1. Savings rate (30)
        $sr = $rate($b['savings']);
        $gap = max($income * 0.2 - $b['savings'], 0);
        $add('Rasio Tabungan (Savings Rate)', $pct($sr), '≥ 20% pemasukan', 30, $sr / 0.2, [
            'good' => 'Bagus! Pertahankan kebiasaan menabung dengan sistem "bayar diri sendiri dulu" (auto-debit di tanggal gajian).',
            'warn' => 'Tabungan mendekati target. Tambah ' . rupiah($gap) . ' per bulan untuk mencapai 20%.',
            'bad'  => 'Tabungan terlalu rendah. Mulai dari kecil: sisihkan minimal 10% di awal bulan, lalu naikkan 1% tiap bulan. Kekurangan dari target: ' . rupiah($gap) . '.',
        ]);

        // 2. Kebutuhan pokok (20)
        $nr = $rate($b['needs']);
        $add('Kebutuhan Pokok', $pct($nr), '≤ 50% pemasukan', 20, $nr <= 0.5 ? 1 : 1 - ($nr - 0.5) / 0.3, [
            'good' => 'Kebutuhan pokok terkendali dan memberi ruang untuk menabung.',
            'warn' => 'Kebutuhan pokok sedikit tinggi. Tinjau tagihan berulang (listrik, internet, asuransi) dan cari paket lebih hemat.',
            'bad'  => 'Kebutuhan pokok membebani. Pertimbangkan menaikkan penghasilan, menurunkan biaya sewa/transport, atau menegosiasikan tagihan.',
        ]);

        // 3. Keinginan (15)
        $wr = $rate($b['wants']);
        $add('Keinginan (Gaya Hidup)', $pct($wr), '≤ 30% pemasukan', 15, $wr <= 0.3 ? 1 : 1 - ($wr - 0.3) / 0.3, [
            'good' => 'Pengeluaran gaya hidup sehat. Sisakan sedikit untuk menikmati hidup agar anggaran tetap realistis.',
            'warn' => 'Gaya hidup mulai melewati batas. Terapkan aturan tunggu 24 jam sebelum membeli barang non-esensial.',
            'bad'  => 'Pengeluaran keinginan terlalu besar. Audit langganan, batasi makan di luar, dan tetapkan batas bulanan per kategori di menu Anggaran.',
        ]);

        // 4. Rasio cicilan (15)
        $dr = $rate($b['debt']);
        $add('Rasio Cicilan (DSR)', $pct($dr), '≤ 30% pemasukan', 15, $dr <= 0.3 ? 1 : 1 - ($dr - 0.3) / 0.2, [
            'good' => $b['debt'] > 0 ? 'Beban cicilan aman. Jika ada utang berbunga tinggi, tetap prioritaskan pelunasan lebih cepat.' : 'Anda bebas cicilan. Pertahankan, dan hindari utang konsumtif.',
            'warn' => 'Cicilan mendekati batas aman. Hindari menambah utang baru dan pertimbangkan melunasi yang bunganya tertinggi dulu (metode avalanche).',
            'bad'  => 'Cicilan terlalu berat dan berisiko gagal bayar. Prioritaskan pelunasan, restrukturisasi bila perlu, dan hentikan utang baru.',
        ]);

        // 5. Dana darurat (20)
        $add('Dana Darurat', number_format($efMonths, 1, ',', '.') . ' bulan', '≥ 6 bulan pengeluaran wajib', 20, $efMonths / 6, [
            'good' => 'Dana darurat memadai. Simpan di instrumen likuid dan aman (tabungan/reksa dana pasar uang).',
            'warn' => 'Dana darurat sudah terbentuk sebagian. Target ideal ' . rupiah($result['ef_target']) . ' (6× pengeluaran wajib).',
            'bad'  => $monthlyEssential > 0
                ? 'Dana darurat belum cukup. Buat target "Dana Darurat" di menu Target dan tandai sebagai dana darurat. Targetkan dulu 3× pengeluaran wajib = ' . rupiah($monthlyEssential * 3) . '.'
                : 'Belum ada data pengeluaran wajib. Catat transaksi 1–3 bulan dan buat target Dana Darurat.',
        ]);

        $score = (int) round(collect($ind)->sum('points'));
        $result['indicators'] = $ind;
        $result['score'] = $score;
        $result['grade'] = match (true) {
            $score >= 80 => ['label' => 'Sehat', 'tone' => 'emerald'],
            $score >= 60 => ['label' => 'Cukup Sehat', 'tone' => 'amber'],
            $score >= 40 => ['label' => 'Perlu Perhatian', 'tone' => 'orange'],
            default      => ['label' => 'Kritis', 'tone' => 'rose'],
        };

        return $result;
    }
}