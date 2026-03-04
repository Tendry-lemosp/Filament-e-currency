@extends('layouts.auth')

@section('title', 'Dashbord')

@section('content')

    <!-- [ Main Content ] start -->
    <div class="row">

        @foreach ($accounts as $account)
            @php
                $devise = $account->devise;
                $rate = $devise->is_default ? 1 : optional($devise->latestExchangeRate)->rate;

                $balanceMGA = $rate ? $account->balance * $rate : null;

                $bgClass = match ($devise->code) {
                    'MGA' => 'bg-grd-primary',
                    'EUR' => 'bg-grd-success',
                    'USD' => 'bg-grd-danger',
                    default => 'bg-grd-secondary',
                };
            @endphp

            <div class="col-md-4">
                <div class="card {{ $bgClass }} order-card" data-devise="{{ $devise->code }}"
                    data-balance="{{ $account->balance }}">
                    <div class="card-body">

                        <h6 class="text-white">
                            Solde ({{ $devise->code }})
                        </h6>

                        <h2 class="text-end text-white">
                            <i class="feather icon-award float-start"></i>
                            <span class="balance-value">
                                {{ $devise->symbol }}
                                {{ number_format($account->balance, 2, ',', ' ') }}
                            </span>
                        </h2>

                        {{-- Taux --}}
                        <p class="m-b-0">
                            1 {{ $devise->code }}
                            <span class="float-end rate-value">
                                {{ number_format($rate, 0, ' ', ' ') }} Ar
                            </span>
                        </p>

                        {{-- Conversion MGA --}}
                        <p class="m-b-0">
                            @if ($devise->is_default)
                                --
                                <span class="float-end">--</span>
                            @else
                                Solde en MGA
                                <span class="float-end balance-mga">
                                    {{ number_format($balanceMGA, 0, ' ', ' ') }} Ar
                                </span>
                            @endif
                        </p>

                    </div>
                </div>
            </div>
        @endforeach

    </div>
    <!-- [ Main Content ] end -->

@endsection
