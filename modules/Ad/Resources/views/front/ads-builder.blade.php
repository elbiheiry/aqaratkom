<script>
    const buildAds = (ads) => {
        const adsContainerResults = document.querySelector("#result-ads .row");
        const adsHtml = ads
            .map((ad) => {
                //  <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#not-licensed-ad-modal"
                // class="watch-details">
                let adLink = "";
                if (ad.is_licensed) {
                    adLink = ` <a href="${ad.link}"`;
                } else {
                    adLink =
                        ` <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#not-licensed-ad-modal"`;
                }
                return `
                    <div class="col-lg-6 col-md-6" id="favorite-${ad.uuid}"  data-sal-duration="700" data-sal="slide-up">
                        <div class="feat">
                            <div class="photo" ${adLink}>
                                    <a href="${ad.is_licensed? adLink :'javascript:;'}">
                                        <img src="${ad.estate.media[0].url}" class="photo" />
                                    </a>
                            </div>
                            <div class="info">
                                <div class="content">
                                    <p class="title" ${adLink}>
                                        <a href="${ad.is_licensed? adLink :'javascript:;'}">
                                            ${ad.estate.title}
                                        </a>
                                    </p>
                                    <p class="sub-title">${ad.estate.address}</p>
                                </div>
                                <div class="d-flex" style="padding:5px 15px; justify-content:space-between">

                                    <div class="amount">
                                        <span><img src="{{ asset('front-end/images/menu (3).png') }}">
                                            ${ad.estate.category}</span>
                                    </div>


                                    <div class="amount">
                                        <span><img
                                                src="{{ asset('front-end/images/Group 539.png') }}">${ad.accepted_at}</span>
                                    </div>


                                    <div class="amount">
                                        <span><img
                                                src="{{ asset('front-end/images/Group 44464.svg') }}">${ad.estate.area}
                                            متر</span>

                                    </div>
                                </div>

                            </div>
                            <div class="d-flex" style="padding:0px 15px; justify-content:space-between">

                                <div class="verify ${ad.is_licensed? '' :'unactive'}">
                                    <span>${ad.is_licensed? 'مرخص' :'غير مرخص'}</span>
                                </div>
                                <div class="verify price ">
                                    <p>${ad.price} ريال</p>
                                </div>

                            </div>
                            <a href="${ad.is_licensed? adLink :'javascript:;'}" class="watch-details"  ${ad.is_licensed?'' :'data-bs-toggle="modal" data-bs-target="#not-licensed-ad-modal"'}>
                                مشاهدة تفاصيل الإعلان
                                <i class="fa-solid fa-arrow-left"></i>
                            </a>
                        </div>
                    </div>
                `;
            })
            .join("");
        if (currentPage == 1)
            adsContainerResults.innerHTML = adsHtml;
        else
            adsContainerResults.innerHTML += adsHtml;
    };
</script>
