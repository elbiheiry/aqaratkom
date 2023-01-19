                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="parent d-flex">
                                                            <figure class="photo">
                                                                <a
                                                                    href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}">
                                                                    <img
                                                                        src="{{ asset($ad->estate->media->first()->url) }}">
                                                                </a>
                                                            </figure>
                                                            <div class="info">
                                                                <p class="title">
                                                                    <a
                                                                        href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}">
                                                                        {{ $ad->estate->title }}
                                                                    </a>
                                                                </p>
                                                                <p class="sub-title">{{ $ad->estate->address }}</p>
                                                                <div class="row">
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>{{ $ad->estate->category->name }}</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>{{ $ad->formattedAcceptedDate }}</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>{{ $ad->views }}</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>{{ $ad->estate->area }} متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>{{ \number_format($ad->price) }} ريال</p>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        @if ($ad->status->value == 'approved')
                                                            <button class="mt-4"
                                                                onclick="refresh('{{ $ad->uuid }}')">تحديث</button>
                                                        @endif

                                                    </div>

                                                </div>
