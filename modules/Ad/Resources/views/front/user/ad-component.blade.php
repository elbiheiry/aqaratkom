                                                <div class="col-md-6">
                                                    <div class="all">
                                                        <div class="dropdown">
                                                            <a class="nav-link dropdown-toggle" href="#"
                                                                id="navbarDropdown" role="button"
                                                                data-bs-toggle="dropdown" aria-expanded="false">
                                                                <i class="fa-solid fa-ellipsis-vertical"></i>
                                                            </a>
                                                            <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                                                                <li><a class="dropdown-item"
                                                                        href="{{ route('front.ad.edit', ['ad' => $ad->uuid]) }}">تعديل
                                                                        الاعلان</a></li>
                                                                <li><a class="dropdown-item" href="javascript:;"
                                                                        onclick="deleteAd('{{ $ad->uuid }}')">حذف
                                                                        الاعلان</a></li>
                                                                @if ($ad->status->value == 'approved')
                                                                    <li>
                                                                        <a class="dropdown-item" href="javascript:;"
                                                                            onclick="copyContent('{{ route('front.aqar.show', ['ad' => $ad->uuid]) }}')">مشاركة
                                                                            الاعلان</a>
                                                                    </li>
                                                                    <li>
                                                                        <a class="dropdown-item" href="javascript:;"
                                                                            onclick="unactiveAd('{{ $ad->uuid }}')">إلغاء
                                                                            تنشيط الإعلان</a>
                                                                    </li>
                                                                @endif
                                                                @if ($ad->status->value == 'closed')
                                                                    <li>
                                                                        <a class="dropdown-item" href="javascript:;"
                                                                            onclick="activeAd('{{ $ad->uuid }}')">
                                                                            تنشيط الإعلان</a>
                                                                    </li>
                                                                @endif
                                                            </ul>
                                                        </div>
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
                                                                            <span>
                                              <img src="{{ asset('front-end/images/profile/Group 538.png') }} " />                                        {{ $ad->formattedAcceptedDate }}</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>
                                        <img src="{{ asset('front-end/images/profile/Group 11078.png') }} " />                                        {{ $ad->views }}</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6">
                                                                        <div class="amount">
                                                                            <span>
                                          <img src="{{ asset('front-end/images/profile/m-2.png') }} " />                                         {{ $ad->estate->area }} متر</span>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-12">
                                                                        <div class="price">
                                                                            <p>{{ \number_format($ad->price) }} ريال
                                                                            </p>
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
