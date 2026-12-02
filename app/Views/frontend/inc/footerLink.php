<?= view('frontend/inc/footer') ?>

    <!-- Javascript -->

    <script src="<?=base_url('public/assets/template/');?>assets/js/plugin/bootstrap.min.js"></script>
    <script src="<?=base_url('public/assets/template/');?>assets/js/plugin/jquery.min.js"></script>
    <script src="<?=base_url('public/assets/template/');?>assets/js/plugin/swiper-bundle.min.js"></script>
    <script src="<?=base_url('public/assets/template/');?>assets/js/plugin/bootstrap-select.min.js"></script>
    <script src="<?=base_url('public/assets/template/');?>assets/js/plugin/count-down.js"></script>
    <script src="<?=base_url('public/assets/template/');?>assets/js/plugin/drift.min.js"></script>
    
    <script src="<?=base_url('public/assets/template/');?>assets/js/plugin/infinityslide.js"></script>
    <script src="<?=base_url('public/assets/template/');?>assets/js/plugin/wow.min.js"></script>
    <script src="<?=base_url('public/assets/template/');?>assets/js/plugin/parallaxie.js"></script>


    <script src="<?=base_url('public/assets/template/');?>assets/js/carousel.js"></script>
    <script src="<?=base_url('public/assets/template/');?>assets/js/main.js"></script>
    <script src="<?=base_url('public/assets/js/sweetalert.js');?>"></script>
    <script src="<?= base_url('public/assets/js/toastr.min.js') ;?>"></script>
    <script src="<?=base_url('public/assets/js/app.js');?>" ></script>
    <script>
        App.init({
        'siteUrl' : '<?=base_url()?>'
        })
    </script>
    <script src="<?=base_url('public/assets/template/assets/js/products.js');?>" ></script>
 <script>
                          var url = 'https://wati-integration-service.clare.ai/ShopifyWidget/shopifyWidget.js?47253';
    var s = document.createElement('script');
    s.type = 'text/javascript';
    s.async = true;
    s.src = url;
    var options = {
  "enabled":true,
  "chatButtonSetting":{
      "backgroundColor":"#4dc247",
      "ctaText":"",
      "borderRadius":"25",
      "marginLeft":"0",
      "marginBottom":"150",
      "marginRight":"40",
      "position":"right"
  },
  "brandSetting":{
      "brandName":"LEVORAHOMEZ",
      "brandSubTitle":"Levora Homez",
      "brandImg":"<?=base_url(getappdata('applogo'));?>",
      "welcomeText":"Hi there!\nHow can I help you?",
      "messageText":"",
      "backgroundColor":"#0a5f54",
      "ctaText":"Start Chat",
      "borderRadius":"25",
      "autoShow":false,
      "phoneNumber":"<?=getappdata('phone');?>"
  }
};
    s.onload = function() {
        CreateWhatsappChatWidget(options);
    };
    var x = document.getElementsByTagName('script')[0];
    x.parentNode.insertBefore(s, x);
    </script>