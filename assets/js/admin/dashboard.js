(function ($) {
    var dashboard = function () {
        var self = this;

        this.selector = {
            statisticTotalAccess: $('.admin-dashboard-sumary-number.total-access'),
            statisticTotalUser: $('.admin-dashboard-sumary-number.total-user'),
            statisticTotalContact: $('.admin-dashboard-sumary-number.total-contact'),
            listNewUser: $('#admin-dashboard-new-user-list'),
            listOnlineUser: $('#admin-dashboard-online-user-list'),
        };

        this.templates = {
            newUserItem: 'admin-dashboard-template-user-new',
            onlineUserItem: 'admin-dashboard-template-user-online'
        };

        this.templateUtil = new templateUtil();
        this.ajaxUtil = new ajaxCaller();
        this.timeUtil = new timeUtil();

        this.loadStatistic = function () {
            this.ajaxUtil.reset()
                    .setUrl('AdminDashboardAPI/statistic')
                    .setMethod('get')
                    .setError(function () {
                        addDialog('Đã có lỗi xảy ra!', 'Vui lòng thực hiện lại sau.');
                    })
                    .setSuccess(function (rawResult) {
                        result = JSON.parse(rawResult);
                        self.onLoadStatistic(result);
                    })
                    .ajaxCall();
        };

        this.onLoadStatistic = function (result) {
            if (result.status == 'OK') {
                this.selector.statisticTotalAccess.text(result.data.total_access);
                this.selector.statisticTotalUser.text(result.data.total_user);
                this.selector.statisticTotalContact.text(result.data.total_contact);
            }
        };
        
        this.loadNewUser = function () {
            this.ajaxUtil.reset()
                    .setUrl('AdminDashboardAPI/newUser')
                    .setMethod('get')
                    .setError(function () {
                        addDialog('Đã có lỗi xảy ra!', 'Vui lòng thực hiện lại sau.');
                    })
                    .setSuccess(function (rawResult) {
                        result = JSON.parse(rawResult);
                        self.onLoadNewUser(result);
                    })
                    .ajaxCall();
        };

        this.onLoadNewUser = function (result) {
            if (result.status == 'NG') {
                this.selector.listNewUser.text(result.msg);
            } else if (result.data.length == 0){
                this.selector.listNewUser.text('Danh sách trống');
            } else {
                this.selector.listNewUser.html("");
                result.data.forEach(function (item, idx) {
                    var timeCreateInfo = '--';
                    var dateCreateInfo = '--';
                    
                    if (item.m_time_create != null){
                        var timeCreate = self.timeUtil.toLocal(item.m_time_create * 1000);
                        dateCreateInfo = self.timeUtil.getInfoFromDate(timeCreate).dateString;
                    }
                    var str = self.templateUtil.render(self.templates.newUserItem, {
                        'avatar': item.r_avatar.small,
                        'name': item.m_name,
                        'register-date': dateCreateInfo
                    });
                    self.selector.listNewUser.append(str);
                });
                this.selector.listNewUser.find('img.lazyload').lazyLoadImages();
            }
        };
        
        this.loadOnlineUser = function () {
            this.ajaxUtil.reset()
                    .setUrl('AdminDashboardAPI/onlineUser')
                    .setMethod('get')
                    .setError(function () {
                        addDialog('Đã có lỗi xảy ra!', 'Vui lòng thực hiện lại sau.');
                    })
                    .setSuccess(function (rawResult) {
                        result = JSON.parse(rawResult);
                        self.onLoadOnlineUser(result);
                    })
                    .ajaxCall();
        };

        this.onLoadOnlineUser = function (result) {
            if (result.status == 'NG') {
                this.selector.listOnlineUser.text(result.msg);
            } else if (result.data.length == 0){
                this.selector.listOnlineUser.text('Danh sách trống');
            } else {
                this.selector.listOnlineUser.html("");
                result.data.forEach(function (item, idx) {
                    var timeOnlineInfo = '--';
                    if (item.m_time_online != null){
                        var timeOnline = self.timeUtil.toLocal(item.m_time_online * 1000);
                        timeOnlineInfo = self.timeUtil.getInfoFromDate(timeOnline).timeago;
                    }
                    var str = self.templateUtil.render(self.templates.onlineUserItem, {
                        'avatar': item.r_avatar.small,
                        'name': item.m_name,
                        'online-time': timeOnlineInfo
                    });
                    self.selector.listOnlineUser.append(str);
                });
                this.selector.listOnlineUser.find('img.lazyload').lazyLoadImages();
            }
        };


        this.loadStatistic();
        this.loadNewUser();
        this.loadOnlineUser();

        // Events

    };
    $(document).ready(function () {
        new dashboard();
    });
})($);