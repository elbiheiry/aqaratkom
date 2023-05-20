@extends('front-end.main')

@section('content')
    <section class="aqar-company pagination">
        <div class="container">

            <div class="row">
                @foreach ($companies as $company)
                    <div class="col-lg-3 col-md-4 col-6">
                        <div class="company">
                            <figure class="photo">
                                <a href="{{ route('front.companies.show', ['company' => $company->uuid]) }}?type=sell">
                                    <img src="{{ asset('storage/companies/' . $company->logo) }}" />
                                </a>
                            </figure>
                            <div class="address">
                                <a href="#">
                                    {{ $company->user->name }}
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            {{ $companies->links('pagination::simple-bootstrap-5') }}
        </div>
    </section>
@endsection
