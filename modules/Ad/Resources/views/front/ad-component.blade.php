                                    <div class="col-md-6" id="favorite-{{ $ad->uuid }}">
                                        <div class="feat hvr-reveal">
                                            <div class="photo hover-effect">
                                                {{-- <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}"> --}}
                                                <img src="{{ asset($ad->estate->media->first()->url) }}" class="photo" />
                                                @if (isset($isFavorite) && $isFavorite)
                                                    <button class="heart"
                                                        onclick="toggleFavorite('{{ $ad->uuid }}','ad',true)">
                                                        <i class="fa-solid fa-xmark"></i>
                                                    </button>
                                                @endif
                                                {{-- </a> --}}
                                            </div>
                                            <div class="info">
                                                <ul>
                                                    <li>
                                                        <div class="first">
                                                            <p>{{ $ad->estate->title }}</p>
                                                        </div>
                                                        <div class="second">
                                                            <i class="fa-regular fa-eye"></i>
                                                            <span>{{ $ad->views }}</span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="first">
                                                            <p>
                                                            <img
                                                                src="{{ asset('front-end/images/icons/place.png') }}" />
                                                            <span>
                                                              
                                                                {{ $ad->estate->address }}
                                                            </span>
                                                              </p>
                                                        </div>
                                                        <div class="second">
                                                            <h2>{{ \number_format($ad->price) }} ريال</h2>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="first">
                                                            <img
                                                                src="{{ asset('front-end/images/icons/plans.png') }}" />

                                                            <span>{{ $ad->estate->area }} متر</span>
                                                        </div>
                                                        <div class="second">
                                                            <img
                                                                src="{{ asset('front-end/images/icons/plans.png') }}" />

                                                            <span>{{ $ad->estate->bedroom }} غرف</span>
                                                        </div>
                                                        <div class="second">
                                                            <img
                                                                src="{{ asset('front-end/images/icons/time.png') }}" />

                                                            <span>{{ $ad->formattedAcceptedDate }}</span>
                                                        </div>
                                                    </li>
                                                </ul>
                                                <a href="{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}"
                                                    class="watch-details">
                                                    مشاهدة تفاصيل الإعلان
                                                    <i class="fa-solid fa-arrow-left"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
