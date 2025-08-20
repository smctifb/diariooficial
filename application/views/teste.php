<form action="<?php echo  base_url('/teste/decript')?>" method="post">
  <label for="senha_criptografada">Senha Criptografada:</label>
  <input type="password" id="senha_criptografada" name="senha_criptografada"><br><br>
  <label for="senha_original">Senha Original:</label>
  <input type="password" id="senha_original" name="senha_original"><br><br>
  <input type="submit" value="Submit">
</form>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>

  <input type="hidden" name="news-id" id="newsId" value="13">
  <input type="hidden" name="app-base-url" id="appBaseUrl" value="<?php echo base_url() ?>">
</head>
<body>
<script>var appBaseUrl = '<?php echo base_url()?>';</script>
    <script src="<?php echo base_url('assets/js/plugins/plugins.bundle.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
    <script src="<?php echo base_url('assets/js/plugins/prismjs.bundle.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
    <script src="<?php echo base_url('assets/js/plugins/scripts.bundle.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
    <script src="<?php echo base_url('assets/js/plugins/jquery.validate.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
    <script src="<?php echo base_url('assets/js/inputmask.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
    <script src="<?php echo base_url('assets/js/login.js?v='.JS_PLUGINS_VERSION.'') ?>"></script>
<script>

$(document).ready(function() {
  setTimeout(function() {
    checkVisitedNews();
  }, 3000);

  function checkVisitedNews() {
    const newsId = $("#newsId").val(); 
    const localStorageKey = `edu_new_${newsId}`;
    
    if (!localStorage.getItem(localStorageKey)) {
      $.ajax({
          url: appBaseUrl + "news/visit",
          dataType: "json",
          quietMillis: 1500,
          type: "POST",
          data: {newsId: newsId },
      }).done(function (result){
          if(result.status){
            localStorage.setItem(localStorageKey, "visited");  
          }
      });
    }
  }
});

</script>
</body>
</html>