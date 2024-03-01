(function ($) {
    let elp = function () {
        let self = this;
        let bannerTextList = {
                                    'en': ["Connection", "Creativity", "Innovation"],
                                    'ko': ["연결", "창의성", "혁신"],
                                    'vi': ["Sự kết nối", "Sự sáng tạo", "Sự đổi mới"]
                                };
        let bannerImgPathList = ["assets/img/page/service/elp/elp-connection.png",
                                        "assets/img/page/service/elp/elp-creative.jpg",
                                        "assets/img/page/service/elp/elp-innovation.jpg"]
        let bannerRun = 1;

        let slideTextSelector = $('.elp-banner-item-left-slideText');
        let slideImgSelector = $('.elp-banner-slideImg-img');
        let langSelected = $('#pageSetting').data('lang');

        setInterval(function (){
            if(bannerRun > 2){
                bannerRun = 0;
            }
            slideTextSelector.html(bannerTextList[langSelected][bannerRun]);
            slideImgSelector.attr("src", bannerImgPathList[bannerRun]);
            $('.elp-banner-item-right-slideBar .line-'+ bannerRun).addClass('active');
            if (bannerRun == 0){
                $('.elp-banner-item-right-slideBar .line-2').removeClass('active');
            }else {
                let lineNumber = bannerRun-1;
                $('.elp-banner-item-right-slideBar .line-'+lineNumber).removeClass('active');
            }
            bannerRun++;
        },4000)

////////// Event ////////////


    };

    $(document).ready(function () {
        new elp();
    });
})($);
