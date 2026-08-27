<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Member;
use App\Models\Gubun;
use App\Models\Product;
use App\Models\Jangbu;
use Carbon\Carbon;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // 기존 데모 데이터 초기화
        DB::table('jangbus')->delete();
        DB::table('products')->delete();
        DB::table('gubuns')->delete();
        DB::table('members')->delete();

        // ---------- 사용자 ----------
        $this->member('admin', 'admin123', '관리자', '01011112222', 1);
        $this->member('staff', 'staff123', '김재고', '01033334444', 0);

        // ---------- 구분(카테고리) ----------
        $gubunNames = ['음료', '스낵', '라면/간편식', '유제품', '생활용품', '주류'];
        $gubuns = [];
        foreach ($gubunNames as $n) {
            $g = new Gubun();
            $g->name = $n;
            $g->save();
            $gubuns[$n] = $g->id;
        }

        // ---------- 상품 ----------
        // [상품명, 구분, 판매가]
        $productDefs = [
            ['코카콜라 500ml', '음료', 1900],
            ['제주 삼다수 2L', '음료', 1350],
            ['포카리스웨트 620ml', '음료', 2100],
            ['레쓰비 마일드 캔커피', '음료', 1000],
            ['새우깡 90g', '스낵', 1500],
            ['포카칩 오리지널', '스낵', 1700],
            ['오리온 초코파이 12개입', '스낵', 5400],
            ['농심 신라면 5개입', '라면/간편식', 4200],
            ['오뚜기 진라면 순한맛', '라면/간편식', 780],
            ['삼양 불닭볶음면', '라면/간편식', 1600],
            ['햇반 210g', '라면/간편식', 1800],
            ['서울우유 1L', '유제품', 2900],
            ['바나나맛 우유 240ml', '유제품', 1700],
            ['요플레 오리지널 4입', '유제품', 3200],
            ['크리넥스 각티슈 200매', '생활용품', 2500],
            ['다우니 섬유유연제 1L', '생활용품', 8900],
            ['참이슬 후레쉬 360ml', '주류', 1900],
            ['카스 프레시 500ml', '주류', 2400],
        ];

        $products = [];
        foreach ($productDefs as $d) {
            $p = new Product();
            $p->gubuns_id = $gubuns[$d[1]];
            $p->name = $d[0];
            $p->price = $d[2];
            $p->jaego = 0;
            $p->pic = null;
            $p->save();
            $products[] = $p;
        }

        // ---------- 입출고 장부 ----------
        // 각 상품: 초기 매입(io=0) + 2~8월에 걸친 매출(io=1)
        mt_srand(20260827);
        $today = date('Y-m-d');
        foreach ($products as $idx => $p) {
            $cost = (int) round($p->price * 0.68 / 10) * 10; // 매입 단가(원가)

            // 매입: 2~3회 대량 입고
            $totalIn = 0;
            $inCount = mt_rand(2, 3);
            for ($k = 0; $k < $inCount; $k++) {
                $qty = mt_rand(40, 120);
                $totalIn += $qty;
                $month = mt_rand(1, 7);
                $day = mt_rand(1, 27);
                $this->ledger(0, "2026-$month-$day", $p->id, $cost, $qty, 0, $qty * $cost, '정기 매입');
            }

            // 매출: 여러 달에 걸쳐 판매
            $totalOut = 0;
            $saleMonths = [2, 3, 4, 5, 6, 7, 8];
            foreach ($saleMonths as $m) {
                // 일부 달은 건너뛰어 자연스럽게
                if (mt_rand(0, 100) < 20) continue;
                $times = mt_rand(1, 3);
                for ($t = 0; $t < $times; $t++) {
                    $qty = mt_rand(3, 22);
                    if ($totalOut + $qty > $totalIn - 5) break; // 재고 이상 판매 방지
                    $totalOut += $qty;
                    $day = ($m == 8) ? mt_rand(1, 26) : mt_rand(1, 28);
                    $this->ledger(1, sprintf('2026-%02d-%02d', $m, $day), $p->id, $p->price, 0, $qty, $qty * $p->price, '매장 판매');
                }
            }

            // 오늘자 입·출고 (매입장/매출장 기본 화면용)
            if ($idx < 8) {
                $qi = mt_rand(20, 60);
                $totalIn += $qi;
                $this->ledger(0, $today, $p->id, $cost, $qi, 0, $qi * $cost, '오늘 입고');
            }
            if ($idx >= 4 && $idx < 12) {
                $qo = mt_rand(3, 15);
                if ($totalOut + $qo <= $totalIn - 3) {
                    $totalOut += $qo;
                    $this->ledger(1, $today, $p->id, $p->price, 0, $qo, $qo * $p->price, '오늘 판매');
                }
            }

            // 재고 = 총입고 - 총출고
            $p->jaego = $totalIn - $totalOut;
            $p->save();
        }

        $this->command->info(
            'Demo seeded: ' . Member::count() . ' members, ' . Gubun::count() . ' gubuns, ' .
            Product::count() . ' products, ' . Jangbu::count() . ' ledger rows.'
        );
    }

    private function member($uid, $pwd, $name, $tel, $rank): void
    {
        $m = new Member();
        $m->uid = $uid;
        $m->pwd = $pwd;
        $m->name = $name;
        $m->tel = $tel;
        $m->rank = $rank;
        $m->save();
    }

    private function ledger($io, $writeday, $pid, $price, $numi, $numo, $prices, $bigo): void
    {
        $j = new Jangbu();
        $j->io = $io;
        $j->writeday = Carbon::parse($writeday)->format('Y-m-d');
        $j->products_id = $pid;
        $j->price = $price;
        $j->numi = $numi;
        $j->numo = $numo;
        $j->prices = $prices;
        $j->bigo = $bigo;
        $j->save();
    }
}
