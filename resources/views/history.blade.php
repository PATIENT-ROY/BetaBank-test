@extends('layouts.app')

@section('title', 'История — BetaBank')

@section('content')
<section class="bg-white py-5 shadow-sm ring-1 ring-slate-200/60 rounded-2xl overflow-hidden history-section">
    <header class="px-[30px] border-b border-slate-200">
        <h1 class="text-2xl font-semibold">История</h1>
        <div class="mt-8 mb-2 grid grid-cols-12 text-slate-500 text-sm font-medium">
            <div class="col-span-3">Валюта</div>
            <div class="col-span-2 hidden sm:block">Дата</div>
            <div class="col-span-2 hidden md:block">ID</div>
            <div class="col-span-2">Статус</div>
            <div class="col-span-3 text-right">Сумма</div>
        </div>
    </header>

    <div class="history-content">
        @php
            $todayTransactions = [
                [
                    'icon' => 'bitcoin',
                    'name' => 'Bitcoin',
                    'code' => 'BTC',
                    'date' => '22.09.22',
                    'id' => '3293-2434...',
                    'status' => ['type' => 'time', 'value' => '01:22:22'],
                    'amount' => '1.2032',
                    'secondary' => '≈10,032 $'
                ],
                [
                    'icon' => 'target',
                    'name' => 'Target',
                    'code' => 'AIM',
                    'date' => '22.09.22',
                    'id' => '3293-2434...',
                    'status' => ['type' => 'badge', 'label' => 'Эмитент', 'color' => 'bg-[#FFE9E9] text-[#FF4646]'],
                    'amount' => '10,000 $',
                    'secondary' => '1.2032 ฿'
                ],
                [
                    'icon' => 'bitcoin',
                    'name' => 'Bitcoin',
                    'code' => 'BTC',
                    'date' => '22.09.22',
                    'id' => '3293-2434...',
                    'status' => ['type' => 'badge', 'label' => 'Конвертировано', 'color' => 'bg-[#F5F5F8] text-[#8D8F9A]'],
                    'amount' => '10,000 $',
                    'secondary' => '1.2032 ฿'
                ],
                [
                    'icon' => 'bitcoin',
                    'name' => 'Bitcoin',
                    'code' => 'BTC',
                    'date' => '22.09.22',
                    'id' => '3293-2434...',
                    'status' => ['type' => 'time', 'value' => '01:22:22'],
                    'amount' => '10,000 $',
                    'secondary' => '1.2032 ฿'
                ]
            ];

            $yesterdayTransactions = [
                [
                    'icon' => 'target',
                    'name' => 'Target',
                    'code' => 'AIM',
                    'date' => '22.09.22',
                    'id' => '3293-2434...',
                    'status' => ['type' => 'badge', 'label' => 'Успешно', 'color' => 'bg-emerald-100 text-emerald-700'],
                    'amount' => '10,000 $',
                    'secondary' => '1.2032 ฿'
                ],
                [
                    'icon' => 'bitcoin',
                    'name' => 'Bitcoin',
                    'code' => 'BTC',
                    'date' => '22.09.22',
                    'id' => '3293-2434...',
                    'status' => ['type' => 'time', 'value' => '01:22:22'],
                    'amount' => '10,000 $',
                    'secondary' => '1.2032 ฿'
                ],
                [
                    'icon' => 'bitcoin',
                    'name' => 'Bitcoin',
                    'code' => 'BTC',
                    'date' => '22.09.22',
                    'id' => '3293-2434...',
                    'status' => ['type' => 'time', 'value' => '01:22:22'],
                    'amount' => '10,000 $',
                    'secondary' => '1.2032 ฿'
                ],
                [
                    'icon' => 'bitcoin',
                    'name' => 'Bitcoin',
                    'code' => 'BTC',
                    'date' => '22.09.22',
                    'id' => '3293-2434...',
                    'status' => ['type' => 'time', 'value' => '01:22:22'],
                    'amount' => '10,000 $',
                    'secondary' => '1.2032 ฿'
                ],
                [
                    'icon' => 'bitcoin',
                    'name' => 'Bitcoin',
                    'code' => 'BTC',
                    'date' => '22.09.22',
                    'id' => '3293-2434...',
                    'status' => ['type' => 'time', 'value' => '01:22:22'],
                    'amount' => '10,000 $',
                    'secondary' => '1.2032 ฿'
                ]
            ];
        @endphp

        <div class="px-[30px] pt-8 pb-4 text-xs uppercase tracking-wide text-[#8D8F9A]">Сегодня</div>
        @foreach($todayTransactions as $row)
            @include('partials.transaction-row', ['transaction' => $row])
        @endforeach

        <div class="px-[30px] pt-8 pb-4 text-xs uppercase tracking-wide text-[#8D8F9A]">Вчера</div>
        @foreach($yesterdayTransactions as $row)
            @include('partials.transaction-row', ['transaction' => $row])
        @endforeach
    </div>
</section>
@endsection
