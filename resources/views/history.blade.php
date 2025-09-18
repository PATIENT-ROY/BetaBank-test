@extends('layouts.app')

@section('title', 'История — BetaBank')

@section('content')
<section class="bg-white shadow-sm ring-1 ring-slate-200/60 rounded-2xl">
    <header class="px-[30px] py-[30px] border-b border-slate-200">
        <h1 class="text-2xl font-semibold">История</h1>
        <div class="mt-[30px] mb-[10px] grid grid-cols-12 text-slate-500 text-sm font-medium">
            <div class="col-span-3">Валюта</div>
            <div class="col-span-2 hidden sm:block">Дата</div>
            <div class="col-span-2 hidden md:block">ID</div>
            <div class="col-span-2">Статус</div>
            <div class="col-span-3 text-right">Сумма</div>
    </header>

    <div>
         <div class="px-[30px] pt-[30px] mb-[30px] text-xs uppercase tracking-wide text-slate-400">Сегодня</div>

        @foreach ([
            [
                'icon' => '₿','name' => 'Bitcoin','code' => 'BTC','date' => '22.09.22','id' => '3293-2434...','status' => ['time' => '01:22:22'],
                'amount' => '1.2032','fiat' => '≈10,032 $'
            ],
            [
                'icon' => '🎯','name' => 'Target','code' => 'AIM','date' => '22.09.22','id' => '3293-2434...','status' => ['badge' => ['label' => 'Эмитент','color' => 'bg-rose-100 text-rose-600']],
                'amount' => '10,000 $','crypto' => '1.2032 ฿'
            ],
            [
                'icon' => '₿','name' => 'Bitcoin','code' => 'BTC','date' => '22.09.22','id' => '3293-2434...','status' => ['badge' => ['label' => 'Конвертировано','color' => 'bg-slate-100 text-slate-600']],
                'amount' => '10,000 $','crypto' => '1.2032 ฿'
            ],
            [
                'icon' => '₿','name' => 'Bitcoin','code' => 'BTC','date' => '22.09.22','id' => '3293-2434...','status' => ['time' => '01:22:22'],
                'amount' => '10,000 $','crypto' => '1.2032 ฿'
            ],
        ] as $row)
        <div class="px-[30px] py-[30px] grid grid-cols-12 items-center gap-[20px]">
            <div class="col-span-3 flex items-center gap-3">
                <div class="h-10 w-10 rounded-full {{ $row['icon'] === '🎯' ? 'bg-red-500' : 'bg-amber-500/90' }} text-white grid place-items-center">
                    @if($row['icon'] === '₿')
                        <img src="{{ asset('images/icons/Bitcoin.png') }}" alt="Bitcoin" class="w-6 h-6">
                    @elseif($row['icon'] === '🎯')
                        <img src="{{ asset('images/icons/Target.png') }}" alt="Target" class="w-6 h-6">
                    @else
                        <span class="text-xl">{{ $row['icon'] }}</span>
                    @endif
                </div>
                <div>
                    <div class="font-medium">{{ $row['name'] }}</div>
                    <div class="text-slate-500 text-sm">{{ $row['code'] }}</div>
                </div>
            </div>
            <div class="col-span-2 hidden sm:block text-slate-600">{{ $row['date'] }}</div>
            <div class="col-span-2 hidden md:block text-slate-600">{{ $row['id'] }}</div>
            <div class="col-span-2">
                @if(isset($row['status']['time']))
                    <span class="inline-flex items-center gap-1 rounded-md bg-sky-100 text-sky-700 px-2.5 py-1 text-xs font-medium">
                        {{ $row['status']['time'] }}
                                <svg class="h-4 w-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12,6 12,12 16,14"></polyline>
                                </svg>
                    </span>
                @elseif(isset($row['status']['badge']))
                    <span class="inline-flex items-center gap-1 rounded-md px-2.5 py-1 text-xs font-medium {{ $row['status']['badge']['color'] }}">
                        {{ $row['status']['badge']['label'] }}
                        @if($row['status']['badge']['label'] === 'Успешно')
                            <img src="{{ asset('images/icons/Coins.png') }}" alt="Coins" class="h-4 w-4">
                        @endif
                    </span>
                @endif
            </div>
            <div class="col-span-3 text-right">
                <div class="font-semibold">{{ $row['amount'] }}</div>
                <div class="text-slate-500 text-sm">{{ $row['fiat'] ?? $row['crypto'] ?? '' }}</div>
            </div>
        </div>
        @endforeach

        <div class="px-[30px] py-[30px] text-xs uppercase tracking-wide text-slate-400">Вчера</div>

        @foreach ([
            [ 'icon' => '🎯','name' => 'Target','code' => 'AIM','date' => '22.09.22','id' => '3293-2434...','status' => ['badge' => ['label' => 'Успешно','color' => 'bg-emerald-100 text-emerald-700']], 'amount' => '10,000 $','crypto' => '1.2032 ฿' ],
            [ 'icon' => '₿','name' => 'Bitcoin','code' => 'BTC','date' => '22.09.22','id' => '3293-2434...','status' => ['time' => '01:22:22'], 'amount' => '10,000 $','crypto' => '1.2032 ฿' ],
            [ 'icon' => '₿','name' => 'Bitcoin','code' => 'BTC','date' => '22.09.22','id' => '3293-2434...','status' => ['time' => '01:22:22'], 'amount' => '10,000 $','crypto' => '1.2032 ฿' ],
            [ 'icon' => '₿','name' => 'Bitcoin','code' => 'BTC','date' => '22.09.22','id' => '3293-2434...','status' => ['time' => '01:22:22'], 'amount' => '10,000 $','crypto' => '1.2032 ฿' ],
            [ 'icon' => '₿','name' => 'Bitcoin','code' => 'BTC','date' => '22.09.22','id' => '3293-2434...','status' => ['time' => '01:22:22'], 'amount' => '10,000 $','crypto' => '1.2032 ฿' ],
        ] as $row)
        <div class="px-[30px] py-[30px] grid grid-cols-12 items-center gap-[20px]">
            <div class="col-span-3 flex items-center gap-3">
                <div class="h-10 w-10 rounded-full {{ $row['icon'] === '🎯' ? 'bg-red-500' : 'bg-amber-500/90' }} text-white grid place-items-center">
                    @if($row['icon'] === '₿')
                        <img src="{{ asset('images/icons/Bitcoin.png') }}" alt="Bitcoin" class="w-6 h-6">
                    @elseif($row['icon'] === '🎯')
                        <img src="{{ asset('images/icons/Target.png') }}" alt="Target" class="w-6 h-6">
                    @else
                        <span class="text-xl">{{ $row['icon'] }}</span>
                    @endif
                </div>
                <div>
                    <div class="font-medium">{{ $row['name'] }}</div>
                    <div class="text-slate-500 text-sm">{{ $row['code'] }}</div>
                </div>
            </div>
            <div class="col-span-2 hidden sm:block text-slate-600">{{ $row['date'] }}</div>
            <div class="col-span-2 hidden md:block text-slate-600">{{ $row['id'] }}</div>
            <div class="col-span-2">
                @if(isset($row['status']['time']))
                    <span class="inline-flex items-center gap-1 rounded-md bg-sky-100 text-sky-700 px-2.5 py-1 text-xs font-medium">
                        {{ $row['status']['time'] }}
                                <svg class="h-4 w-4 text-sky-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <polyline points="12,6 12,12 16,14"></polyline>
                                </svg>
                    </span>
                @elseif(isset($row['status']['badge']))
                    <span class="inline-flex items-center gap-1 rounded-md px-2.5 py-1 text-xs font-medium {{ $row['status']['badge']['color'] }}">
                        {{ $row['status']['badge']['label'] }}
                        @if($row['status']['badge']['label'] === 'Успешно')
                            <img src="{{ asset('images/icons/Coins.png') }}" alt="Coins" class="h-4 w-4">
                        @endif
                    </span>
                @endif
            </div>
            <div class="col-span-3 text-right">
                <div class="font-semibold">{{ $row['amount'] }}</div>
                <div class="text-slate-500 text-sm">{{ $row['fiat'] ?? $row['crypto'] ?? '' }}</div>
            </div>
        </div>
        @endforeach
    </div>
</section>
@endsection
