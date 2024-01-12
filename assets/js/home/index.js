(function ($) {
    let home = function () {
        let self = this;
        this.ajaxUtil = new ajaxCaller();
        $('.home-achievement-item').ObserveInteracted(function (e) {
            $(e).addClass('interacted');
        });

        // setInterval(function (){
//     $('.home-partner .home-partner-item').addClass('run');
//     setTimeout(function (){
//         $('.home-partner .home-partner-item').removeClass('run');
//     },2000);
// },3000);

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
                self.partnerSlide();
            })
            .ajaxCall();

        this.renderPartner = function (){
            for (let i = 0; i<partnerList.length; i++ ){
                partnerListSelector.append('<div class="home-partner-item align-center">' +
                    '                    <div class="home-partner-item-logo margin-bottom-3">' +
                    '                        <img src="'+partnerList[i].urlImg+'"' +
                    '                             alt="Logo"' +
                    '                             class="home-partner-item-logo-img"' +
                    '                        />' +
                    '                    </div>' +
                    '                    <p class="home-partner-item-name textColor-dark">'+partnerList[i].nameEn+'</p>' +
                    '                </div>');
            }
        }

        this.partnerSlide = function(){
            var run = Math.ceil(partnerList.length/2);
            let partnetItemSelector = $('.home-partner .home-partner-item');
            for (let i =1; i<= run; i++){
                setTimeout(function (){
                    var translateNumber = (-2*100*i) + '%';
                    partnetItemSelector.css({
                        transform: translateX(-2*100*i + '%')
                    });
                }, 2000);

            }
        }

    };

    $(document).ready(function () {
        new home();
    });
})($);
