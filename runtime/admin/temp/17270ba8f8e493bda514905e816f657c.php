<?php /*a:1:{s:69:"D:\wwwroot\china.alubaba-aluminum.com\app\admin\view\login\index.html";i:1726644392;}*/ ?>
<!DOCTYPE html>
<html class="html-login">
<head>
  <meta charset="utf-8">
  <title><?php echo htmlentities($sys['title']); ?></title>
  <meta name="renderer" content="webkit">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/static/layui/css/layui.css">
  <link rel="stylesheet" href="/static/css/style.css">
</head>
<body>
<a class="layui-btn" href="/">返回首页</a>
<div class="layadmin-user-login" >
  <div class="layadmin-user-login-main">
    <div class="layadmin-user-login-box layadmin-user-login-header">
      <h2><?php echo htmlentities($sys['login']); ?></h2>
      <p>欢迎您的访问，请在下方输入账号密码进行登录</p>
    </div>
    <form class="layui-form">
      <div class="demo-login-container layadmin-user-login-box">
        <div class="layui-form-item">
          <div class="layui-input-wrap">
            <div class="layui-input-prefix">
              <i class="layui-icon layui-icon-username"></i>
            </div>
            <input type="text" name="username" value="" lay-verify="required" placeholder="用户名" lay-reqtext="请填写用户名" autocomplete="off" class="layui-input" lay-affix="clear">
          </div>
        </div>
        <div class="layui-form-item">
          <div class="layui-input-wrap">
            <div class="layui-input-prefix">
              <i class="layui-icon layui-icon-password"></i>
            </div>
            <input type="password" name="password" value="" lay-verify="required" placeholder="密   码" lay-reqtext="请填写密码" autocomplete="off" class="layui-input" lay-affix="eye">
          </div>
        </div>
        <div class="layui-form-item">
          <button class="layui-btn layui-btn-fluid" lay-submit lay-filter="demo-login" id="subbutton">登录</button>
        </div>
      </div>
    </form>
  </div>
</div>
<script src="/static/js/jquery.min.js"></script>
<script src="/static/layui/layui.js"></script>
<script>
//需要在提交按钮添加id-subbutton
// AJAX
$(function(){
  $('#subbutton').click(function(){
    $.ajax({
      url:"/<?php echo htmlentities($path); ?>/login",
      type:'POST',
      data:$('form').serialize(),
      dataType:'json',
      success:function(data){
        // console.log(data);
        if(data.code == 1){
          layer.msg(data.msg,{
            icon:6,
            time:600
          },function(){
            window.location.reload();
          });
        }else{
          layer.open({
            title:'操作失败',
            content:data.msg,
            icon:5,
            anim:6
          });
        }
      }
    });
    return false;
  });
});
</script>
</body>
</html>