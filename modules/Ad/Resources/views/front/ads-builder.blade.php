<script>
    const buildAds = (ads) => {
        const adsContainerResults = document.querySelector("#result-ads .row");
        const adsHtml = ads
            .map((ad) => {
                return `
                                                    <div class="col-md-6" id="favorite-${ad.uuid}">
                                        <div class="feat">
                                            <div class="photo">
                                                <a href="${ad.link}">
                                                <img src="${ad.estate.media[0].url}" class="photo" />
                                                 </a>
                                            </div>
                                            <div class="info">
                                                <ul>
                                                    <li>
                                                        <div class="first">
                                                            <p>${ad.estate.title}</p>
                                                        </div>
                                                        <div class="second">
                                                            <i class="fa-regular fa-eye"></i>
                                                            <span> ${ad.views}</span>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="first">
                                                        <p>
                                                            <img
                                                                src=" {{ asset('front-end/images/icons/place.png') }}" />
                                                            <span>
                                                                 ${ad.estate.address}
                                                            </span>
                                                            </p>
                                                        </div>
                                                        <div class="second">
                                                            <h2> ${ad.price} ريال</h2>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <div class="first">
                                                            <img
                                                                src=" {{ asset('front-end/images/icons/plans.png') }}" />

                                                            <span> ${ad.estate.area}  متر</span>
                                                        </div>
                                                        <div class="second">
                                                            <img
                                                                src=" {{ asset('front-end/images/icons/plans.png') }}" />

                                                            <span> ${ad.estate.bedroom} غرف</span>
                                                        </div>
                                                        <div class="second">
                                                            <img
                                                                src=" {{ asset('front-end/images/icons/time.png') }}" />

                                                            <span> ${ad.accepted_at}</span>
                                                        </div>
                                                    </li>
                                                </ul>
                                                <a href="${ad.link}"
                                                    class="watch-details">
                                                    مشاهدة تفاصيل الإعلان
                                                    <i class="fa-solid fa-arrow-left"></i>
                                                </a>
                                            </div>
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
