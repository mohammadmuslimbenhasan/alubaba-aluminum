<?php /*a:6:{s:55:"/www/wwwroot/sd7.hdcms.top/app/admin/view/pic/edit.html";i:1727562760;s:58:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/head.html";i:1767746253;s:61:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/authnav.html";i:1748593824;s:61:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/litpice.html";i:1725781878;s:60:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/footer.html";i:1725541954;s:63:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/uploadpic.html";i:1725432486;}*/ ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>修改图片</title>
  <meta name="renderer" content="webkit">
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="/static/layui/css/layui.css">
  <link rel="stylesheet" href="/static/css/style.css">
</head>
<body>
<div class="layui-layout layui-layout-admin">
  <div class="layui-header">
    <div class="layui-logo"><a class="logo" href="/<?php echo htmlentities($path); ?>"><?php echo htmlentities($sys['cmsname']); ?></a></div>
    <!-- 头部区域（可配合layui 已有的水平导航） -->
    <ul class="layui-nav layui-layout-left header-nav">
      <!-- 移动端显示 -->
      <li class="fl layui-hide-sm">
        <div class="topmenu">
        <i class="layui-icon layui-icon-spread-left"></i>
        <span>显示菜单</span>
        </div>
      </li>
      <li class="fl layui-hide-xs"><a href="/<?php echo htmlentities($path); ?>/clear" id="clear" target="_blank"><i class="layui-icon layui-icon-refresh-3"></i>清除缓存</a></li>
      <li class="fl layui-hide-xs"><a href="/" target="_blank"><i class="layui-icon layui-icon-website"></i>网站首页</a></li>
      <?php foreach($navlist as $key => $item): ?>
      <li class="fl layui-hide-xs"><a href="/<?php echo htmlentities($path); ?>/<?php echo htmlentities($item['url']); ?>"><i class="<?php echo htmlentities($item['icon']); ?>"></i><?php echo htmlentities($item['title']); ?></a></li>
      <?php endforeach; ?>
      <li class="fl">
        <button class="layui-btn layui-btn-radius layui-btn-sm layui-btn-normal" href="javascript:void(0)" onclick="history.back();">
          <i class="layui-icon layui-icon-return"></i>
          &nbsp;返回&nbsp;
        </button>
      </li>
    </ul>
    <!-- 右侧内容 -->
    <ul class="layui-nav layui-layout-right header-nav">
      <li class="fl " lay-unselect>
        <a href="javascript:;" id="sitemap" dataurl="/<?php echo htmlentities($path); ?>/sitemap">
          <i class="layui-icon layui-icon-link"></i>
          生成网站地图
        </a>
      </li>
      <li class="layui-nav-item">
        <a href="javascript:;"><i class="layui-icon layui-icon-username"></i><?php echo session('admin.name'); ?></a>
        <dl class="layui-nav-child">
          <dd><a href="javascript:;" id="exit" dataurl="/<?php echo htmlentities($path); ?>/exit" class="tc">退出管理</a></dd>
        </dl>
      </li>
    </ul>
  </div>
  <div class="layui-side left-nav">
    <div class="layui-side-scroll">
      <!-- 左侧导航区域（可配合layui已有的垂直导航） -->
      <ul class="layui-nav layui-nav-tree">
    <?php foreach($authnav as $key => $item): if($item['menu'] != 0): ?>
    <li class="layui-nav-item">
      <a class="" href="javascript:;"><i class="layui-icon <?php echo htmlentities($item['icon']); ?>"></i><cite><?php echo htmlentities($item['title']); ?></cite></a>
      <?php if(!(empty($item['son']) || (($item['son'] instanceof \think\Collection || $item['son'] instanceof \think\Paginator ) && $item['son']->isEmpty()))): foreach($item['son'] as $k => $v): if($v['menu'] != 0): ?>
    <dl class="layui-nav-child"><dd><a href="/<?php echo htmlentities($path); ?>/<?php echo htmlentities($v['linkurl']); ?>"><?php echo htmlentities($v['title']); ?></a></dd></dl>
      <?php endif; ?>
      <?php endforeach; ?>
      <?php endif; ?>
  </li>
    <?php endif; ?>
    <?php endforeach; ?>
      </ul>
    </div>
  </div>
  <div class="layui-body">
    <!-- 内容主体区域 -->
    <div class="layui-card">
      <div class="layui-card-header box-header">修改图片</div>
      <div class="layui-card-body">
        <form class="layui-form">
          <input type="hidden" name="id" value="<?php echo htmlentities($data['id']); ?>">
          <div class="layui-form-item layui-col-xl3">
            <label class="layui-form-label">图片名称：</label>
            <div class="layui-input-block">
              <input type="text" name="title" lay-verify="required" autocomplete="off" placeholder="请输入图片名称" class="layui-input" value="<?php echo htmlentities($data['title']); ?>">
            </div>
          </div>
          <div class="layui-form-item layui-col-xl3">
            <label class="layui-form-label">图片字段：</label>
            <div class="layui-input-block">
              <input type="text" name="field" lay-verify="required" autocomplete="off" placeholder="请输入图片字段" class="layui-input" value="<?php echo htmlentities($data['field']); ?>" readonly="true">
            </div>
          </div>
          <div class="layui-form-item layui-col-xl3">
            <label class="layui-form-label">图片尺寸：</label>
            <div class="layui-input-block">
              <input type="text" name="size" lay-verify="required" autocomplete="off" placeholder="请输入图片尺寸" class="layui-input" value="<?php echo htmlentities($data['size']); ?>">
            </div>
          </div>
          <div class="layui-form-item layui-col-xl3">
            <label class="layui-form-label">排序：</label>
            <div class="layui-input-block">
              <input type="text" name="sort" lay-verify="required" autocomplete="off" placeholder="从小到大排列" class="layui-input" value="<?php echo htmlentities($data['sort']); ?>">
            </div>
          </div>
          <div class="layui-form-item">
  <div class="layui-inline">
    <label class="layui-form-label">封面图：</label>
    <div class="layui-input-block litpic-box">
      <input type="text" id="litpic" name="litpic" autocomplete="off" class="layui-input" placeholder="请上传图片" value="<?php echo htmlentities($data['litpic']); ?>">
    </div>
  </div>
  <div class="layui-inline">
    <button type="button" class="layui-btn layui-btn-normal litpic"><i class="layui-icon layui-icon-upload"></i>上传图片</button>
    <img src="<?php echo htmlentities($data['litpic']); ?>" alt="" class="showpic h50 pl15">
  </div>
</div>
          <div class="layui-form-item sub-btn">
            <div class="layui-input-block">
              <button class="layui-btn" id="update" dataurl="/<?php echo htmlentities($path); ?>/pic/<?php echo htmlentities($data['id']); ?>">立即提交</button>
              <button type="reset" class="layui-btn layui-btn-primary">重置</button>
              <a class="layui-btn" href="javascript:void(0)" onclick="history.back();">返回</a>
            </div>
          </div>
        </form>
      </div>
    </div>
    <!-- 内容主体区域 -->
  </div>
</div>
<script src="/static/js/jquery.min.js"></script>
<script src="/static/js/all.js"></script>
<script src="/static/layui/layui.js" ></script>
<script>
// layui单图上传litipic
layui.use('upload', function(){
  var upload = layui.upload;
  //执行实例
  var uploadInst = upload.render({
    elem: '.litpic' //绑定元素
    ,url: '/<?php echo htmlentities($path); ?>/uploadpic' //上传接口
    ,accept: 'images' //允许上传的文件类型
    ,number: 1 //上传的数量
    ,size: 10240 //文件大小（KB）
    ,exts: 'jpg|png|jpeg' // 文件格式
    ,multiple: false //是否允许选择多个文件
    ,before: function(obj) {
      layer.msg('图片上传中...', {
          icon: 16,
          shade: 0.01,
          time: 0
        })
    }
    ,done: function(res){
      layer.close(layer.msg());//关闭上传提示窗口
      console.log(res);
      if(res.status == 0) {
        return layer.msg(res.msg);
      }
      $('#litpic').attr('value', res.msg);
      $('.showpic').attr('src', res.msg).show('slow');
    }
  });
});
</script>
</body>
</html>