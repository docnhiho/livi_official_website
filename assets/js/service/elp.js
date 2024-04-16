(function ($) {
    let elp = function (translateData) {
        let self = this;
        let langSelected = $('#pageSetting').data('lang');
        let tDataSelected = translateData[langSelected]['service'];
        let bannerTextList = [];
        let bannerImgPathList = ["assets/img/page/service/elp/elp-connection.png",
            "assets/img/page/service/elp/elp-creative.jpg",
            "assets/img/page/service/elp/elp-innovation.jpg"]
        let slideTextSelector = $('.elp-banner-item-left-slideText');
        let slideImgSelector = $('.elp-banner-slideImg-img');

        bannerTextList.push(tDataSelected['elpBannerRun1']);
        bannerTextList.push(tDataSelected['elpBannerRun2']);
        bannerTextList.push(tDataSelected['elpBannerRun3']);
        let bannerRun = 1;
        setInterval(function () {
            if (bannerRun > 2) {
                bannerRun = 0;
            }
            slideTextSelector.html(bannerTextList[bannerRun]);
            slideImgSelector.attr("src", bannerImgPathList[bannerRun]);
            $('.elp-banner-item-right-slideBar .line-' + bannerRun).addClass('active');
            if (bannerRun == 0) {
                $('.elp-banner-item-right-slideBar .line-2').removeClass('active');
            } else {
                let lineNumber = bannerRun - 1;
                $('.elp-banner-item-right-slideBar .line-' + lineNumber).removeClass('active');
            }
            bannerRun++;
        }, 4000)

////////// Event ////////////
    };

    $(document).ready(function () {
        getTrans(['service'])
            .then(function (result) {
                new elp(result.data);
            })
            .catch(function (e) {
                console.log(e);
            })
    });
})($);
