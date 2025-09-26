<div class="px-[30px] py-[11px] grid grid-cols-12 items-center gap-5 hover:bg-slate-50 transition history-row">
    <div class="col-span-3 flex items-center gap-3">
        <div class="h-10 w-10 rounded-full grid place-items-center {{ $transaction['icon'] === 'target' ? 'bg-red-500' : 'bg-amber-500/90' }}">
            @if($transaction['icon'] === 'bitcoin')
                <img src="{{ asset('images/icons/Bitcoin.png') }}" alt="Bitcoin">
            @else
                <img src="{{ asset('images/icons/Target.png') }}" alt="Target">
            @endif
        </div>
        <div>
            <div class="font-medium">{{ $transaction['name'] }}</div>
            <div class="text-[#8D8F9A] text-sm">{{ $transaction['code'] }}</div>
        </div>
    </div>

    <div class="col-span-2 hidden sm:block text-[#8D8F9A]">{{ $transaction['date'] }}</div>
    <div class="col-span-2 hidden md:block text-[#8D8F9A]">{{ $transaction['id'] }}</div>

    <div class="col-span-2">
        @if($transaction['status']['type'] === 'time')
            <span class="inline-flex items-center gap-1 rounded-md bg-blue-100 text-[#078DFE] px-2.5 py-1 text-xs font-medium">
                {{ $transaction['status']['value'] }}
                <img src="{{ asset('images/icons/clock 05.png') }}" alt="Clock" class="h-4 w-4">
            </span>
        @elseif($transaction['status']['type'] === 'badge')
            <span class="inline-flex items-center gap-1 rounded-md px-2.5 py-1 text-xs font-medium {{ $transaction['status']['color'] }}">
                {{ $transaction['status']['label'] }}
                @if($transaction['status']['label'] === 'Успешно')
                    <img src="{{ asset('images/icons/Coins.png') }}" alt="Coins" class="h-4 w-4">
                @endif
            </span>
        @endif
    </div>

    <div class="col-span-3 text-right">
        <div class="font-semibold">{{ $transaction['amount'] }}</div>
        <div class="text-[#8D8F9A] text-sm">{{ $transaction['secondary'] }}</div>
    </div>
</div>
