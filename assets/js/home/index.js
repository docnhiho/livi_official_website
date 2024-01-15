(function ($) {
    let home = function () {
        let self = this;
        let runSlide = 1;

        this.ajaxUtil = new ajaxCaller();

        let partnerPath = 'assets/data/partner.json';
        let partnerList;
        let partnerListSelector = $('.home-partner .home-partner-list');

        this.ajaxUtil
            .setUrl(partnerPath)
            .setMethod('get')
            .setError(function () {
                addDialog('Something wrong', 'Please try again!');
            })
            .setSuccess(function (result) {
                partnerList = result;
                self.renderPartner();
                setInterval(self.partnerSlide, 2000);
            })
            .ajaxCall();

        this.renderPartner = function () {
            for (let i = 0; i < partnerList.length; i++) {
                partnerListSelector.append('<div class="home-partner-item align-center">' +
                    '                    <div class="home-partner-item-logo margin-bottom-3">' +
                    '                        <img src="' + partnerList[i].urlImg + '"' +
                    '                             alt="Logo"' +
                    '                             class="home-partner-item-logo-img"' +
                    '                        />' +
                    '                    </div>' +
                    '                    <p class="home-partner-item-name textColor-dark">' + partnerList[i].nameEn + '</p>' +
                    '                </div>');
            }
        }

        this.partnerSlide = function () {
            let partnerItemSelector = $('.home-partner .home-partner-item');
            let runSlideMax = Math.ceil(partnerList.length / 2);
            if (runSlide < runSlideMax) {
                var translateNumber = (-2 * 100 * runSlide) + '%';
                partnerItemSelector.css({
                    'transform': 'translateX(' + translateNumber + ')'
                });
                runSlide++;
            }else{
                partnerItemSelector.css({
                    'transform': 'translateX(0px)'
                });
                runSlide = 1;
            }
        }


////////// Event ////////////
        $('.home-achievement-item').ObserveInteracted(function (e) {
            $(e).addClass('interacted');
        });

    };

    $(document).ready(function () {
        new home();
    });
})($);
