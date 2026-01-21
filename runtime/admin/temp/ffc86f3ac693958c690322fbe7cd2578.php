<?php /*a:4:{s:59:"/www/wwwroot/sd7.hdcms.top/app/admin/view/arctype/adds.html";i:1727563490;s:58:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/head.html";i:1767746253;s:61:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/authnav.html";i:1748593824;s:60:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/footer.html";i:1725541954;}*/ ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>批量添加栏目</title>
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
      <div class="layui-card-header box-header">批量添加栏目</div>
      <div class="layui-card-body">
        <form class="layui-form">
          <div class="layui-form-item">
            <label class="layui-form-label">上级栏目：</label>
            <div class="layui-input-inline">
              <select name="pid">
                <option value="0" selected="">顶级栏目</option>
                <?php foreach($data as $key=>$item): ?>
                <option value="<?php echo htmlentities($item['id']); ?>" <?php if($item['id'] == $pid): ?> selected<?php endif; ?>><?php if($item['level'] != 0): ?>|<?php else: ?><?php endif; ?><?php echo str_repeat('-',$item['level']*4)?><?php echo htmlentities($item['title']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="layui-form-item layui-col-xl10">
            <label class="layui-form-label">栏目名称：</label>
            <div class="layui-input-block">
              <input type="text" name="title" lay-verify="required" placeholder="请输入栏目名称，用逗号隔开" class="layui-input">
            </div>
          </div>
          <div class="layui-form-item layui-col-xl3">
            <label class="layui-form-label">开始排序：</label>
            <div class="layui-input-block">
              <input type="text" name="sort" lay-verify="required" placeholder="从小到大排列" value="1" class="layui-input">
            </div>
          </div>
          <div class="layui-form-item layui-col-xl10">
            <label class="layui-form-label">栏目类型：</label>
            <div class="layui-input-block">
                <input type="radio" name="type" class="type1" lay-filter="type1" value="1" title="文章列表" <?php if($type == 1): ?> checked<?php endif; ?>>
                <input type="radio" name="type" class="type2" lay-filter="type2" value="2" title="产品列表" <?php if($type == 2): ?> checked<?php endif; ?>>
                <input type="radio" name="type" class="type3" lay-filter="type3" value="3" title="图片列表" <?php if($type == 3): ?> checked<?php endif; ?>>
                <input type="radio" name="type" class="type4" lay-filter="type4" value="4" title="其他列表" <?php if($type == 4): ?> checked<?php endif; ?>>
                <input type="radio" name="type" class="type5" lay-filter="type5" value="5" title="单页面" <?php if($type == 5): ?> checked<?php endif; ?>>
            </div>
          </div>
          <div class="layui-form-item layui-col-xl3">
            <label class="layui-form-label">栏目模板：</label>
            <div class="layui-input-block">
              <input type="text" name="temparctype" lay-verify="required" placeholder="请填写栏目模板" class="layui-input temparctype" value="<?php if($temp['1'] == null): ?>index<?php else: ?><?php echo htmlentities($temp['1']); ?><?php endif; ?>">
            </div>
          </div>
          <div class="layui-form-item layui-col-xl3">
            <label class="layui-form-label">文章模板：</label>
            <div class="layui-input-block">
              <input type="text" name="temparticle" lay-verify="required" placeholder="请填写文章模板" class="layui-input temparticle" value="<?php if($temp['2'] == null): ?>index<?php else: ?><?php echo htmlentities($temp['2']); ?><?php endif; ?>">
            </div>
          </div>
          <div class="clear"></div>
          <div class="line-footer"></div>
          <div class="layui-footer footer-btn">
            <button class="layui-btn" id="save" dataurl="/<?php echo htmlentities($path); ?>/arctype/saveall">立即提交</button>
            <button type="reset" class="layui-btn layui-btn-primary">重置</button>
            <a class="layui-btn" href="javascript:void(0)" onclick="history.back();">返回</a>
          </div>
        </form>
      </div>
    <!-- 内容主体区域 -->
  </div>
</div>
<script src="/static/js/jquery.min.js"></script>
<script src="/static/js/all.js"></script>
<script src="/static/layui/layui.js" ></script>
<script>
// 初始化
layui.use('form', function(){
  var form = layui.form;
  // 类型切换
  form.on('radio(type1)', function(data){
    $('.temparctype').val('index');
    $('.temparticle').val('index');
    $('.body').addClass("none");
  });
  form.on('radio(type2)', function(data){
    $('.temparctype').val('product');
    $('.temparticle').val('product');
    $('.body').addClass("none");
  });
  form.on('radio(type3)', function(data){
    $('.temparctype').val('pic');
    $('.temparticle').val('index');
    $('.body').addClass("none");
  });
  form.on('radio(type4)', function(data){
    $('.temparctype').val('');
    $('.temparticle').val('index');
    $('.body').addClass("none");
  });
  form.on('radio(type5)', function(data){
    $('.temparctype').val('page');
    $('.temparticle').val('index');
    $('.body').removeClass("none");
  });
});
</script>
</body>
</html>