<?php /*a:4:{s:60:"/www/wwwroot/sd7.hdcms.top/app/admin/view/arctype/index.html";i:1727563452;s:58:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/head.html";i:1767746253;s:61:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/authnav.html";i:1748593824;s:60:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/footer.html";i:1725541954;}*/ ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>栏目列表</title>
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
      <div class="layui-card-header box-header">
        <a class="layui-btn layuiadmin-btn-list" href="/<?php echo htmlentities($path); ?>/arctype/create">添加栏目</a>
        <a class="layui-btn layui-btn-normal" href="/<?php echo htmlentities($path); ?>/arctype/adds">批量添加栏目</a>
        <a class="layui-btn layui-btn-normal" href="/<?php echo htmlentities($path); ?>/recpos">推荐位</a>
        <a class="layui-btn layui-btn-normal layuiadmin-btn-list" href="/<?php echo htmlentities($path); ?>/article/uploadall">批量添加单图文章</a>
        <a class="layui-btn layui-btn-normal layuiadmin-btn-list" href="/<?php echo htmlentities($path); ?>/article">全部文章</a>
        <a class="layui-btn layui-btn-normal layuiadmin-btn-list" id="state">一键推荐文章</a>
        <button class="layui-btn layui-btn-primary total-btn">共：<span><?php echo htmlentities(count($data)); ?></span> 条</button>
      </div>
      <div class="layui-card-body">
        <form  class="layui-form" method="post">
          <table class="layui-table mid-table">
            <colgroup>
              <col width="50">
              <col>
            </colgroup>
            <thead>
              <tr>
                <th>ID</th>
                <th>栏目名称</th>
                <th>查看文章</th>
                <th>文章添加</th>
                <th>栏目类型</th>
                <th>文章详情页</th>
                <th class="w100">状态</th>
                <th class="w100">导航</th>
                <th>排序</th>
                <th>操作</th>
              </tr> 
            </thead>
            <?php foreach($data as $key=>$item): ?>
            <tbody>
              <tr>
                <td><?php echo htmlentities($item['id']); ?></td>
                <td class="tl"><?php if($item['level'] != 0): ?>|<?php else: ?><?php endif; ?><?php echo str_repeat('=',$item['level']*5)?><?php echo htmlentities($item['title']); if($item['type'] != 5): ?><span class="red"> [ <?php echo htmlentities($item->article->count()); ?> ]</span><?php endif; ?></td>
                <td>
                  <?php if($item['type'] == 5): ?>
                  <button class="layui-btn layui-btn-disabled layui-btn-sm"><i class="layui-icon layui-icon-face-cry"></i>暂无文章</button>
                  <?php else: ?>
                  <a class="layui-btn layui-btn-normal layui-btn-sm" href="/<?php echo htmlentities($path); ?>/article?arctype_id=<?php echo htmlentities($item['id']); ?>"><i class="layui-icon layui-icon-flag"></i>查看文章</a></td>
                  <?php endif; ?>
                <td>
                <?php if($item['type'] == 5): ?>
                <button class="layui-btn layui-btn-disabled layui-btn-sm"><i class="layui-icon layui-icon-face-cry"></i>禁止添加</button>
                <?php else: ?>
                <a class="layui-btn layui-btn-sm" href="/<?php echo htmlentities($path); ?>/article/create?arctype_id=<?php echo htmlentities($item['id']); ?>"><i class="layui-icon layui-icon-addition"></i>添加文章</a>
                <?php endif; ?>
                </td>
                <td><?php if($item['type'] == 1): ?>文章列表<?php elseif($item['type'] == 2): ?>产品列表<?php elseif($item['type'] == 3): ?>图片列表<?php elseif($item['type'] == 4): ?>其他列表<?php elseif($item['type'] == 5): ?>单页面<?php endif; ?></td>
                <td>
                <?php if($item['type'] == 5): ?>
                <button class="layui-btn layui-btn-disabled layui-btn-sm"><i class="layui-icon layui-icon-face-cry"></i>禁止配置</button>
                <?php else: ?>
                <a class="layui-btn layui-btn-sm" href="/<?php echo htmlentities($path); ?>/arctype/arccon/<?php echo htmlentities($item['id']); ?>"><i class="layui-icon layui-icon-set"></i>配置内容</a>
                <?php endif; ?>
                </td>
                <td class="layui-form"><input type="checkbox" name="status" lay-skin="switch" dataurl="/<?php echo htmlentities($path); ?>/arctype/status/<?php echo htmlentities($item['id']); ?>" dataid="<?php echo htmlentities($item['id']); ?>" lay-filter="status" status="<?php echo htmlentities($item['status']); ?>" lay-text="正常|禁用" <?php if($item['status'] == 1): ?>checked<?php endif; ?>></td>
                <td class="layui-form"><input type="checkbox" name="nav" lay-skin="switch" dataurl="/<?php echo htmlentities($path); ?>/arctype/nav/<?php echo htmlentities($item['id']); ?>" dataid="<?php echo htmlentities($item['id']); ?>" lay-filter="nav" nav="<?php echo htmlentities($item['nav']); ?>" lay-text="显示|隐藏" <?php if($item['nav'] == 1): ?>checked<?php endif; ?>></td>
                <td><input type="text" class="layui-input input-sort" name="sort" value="<?php echo htmlentities($item['sort']); ?>" dataid="<?php echo htmlentities($item['id']); ?>" dataurl="/<?php echo htmlentities($path); ?>/arctype/sort/<?php echo htmlentities($item['id']); ?>"></td>
                <td class="czbtnbox">
                  <a class="layui-btn layui-btn-normal layui-btn-sm" href="/<?php echo htmlentities($path); ?>/arctype/<?php echo htmlentities($item['id']); ?>/edit"><i class="layui-icon layui-icon-edit"></i>编辑</a>
                  <a class="layui-btn layui-btn-danger layui-btn-sm del" href="/<?php echo htmlentities($path); ?>/arctype/<?php echo htmlentities($item['id']); ?>"><i class="layui-icon layui-icon-delete"></i>删除</a></td>
              </tr>
            </tbody>
            <?php endforeach; ?>
          </table>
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
$(function(){
  $('#state').click(function(){
    $.ajax({
      url:"/<?php echo htmlentities($path); ?>/arctype/state",
      type:'POST',
      dataType:'json',
      success:function(data){
        // console.log(data);
        if(data.code == 1){
          layer.msg(data.msg,{
            icon:6,
            time:2000
          },function(){
            // window.location.reload();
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
<script>
layui.use(['form'], function () { // 自动化加载
  var form = layui.form;
  form.on('switch(nav)', function(data){
    var _this = $(this);
    var x = data.elem.checked;//判断开关状态
    if(x == false){
      var nav = 0;
    }else{
      var nav = 1;
    }
    var id = $(this).attr('dataid');
    var url = $(this).attr('dataurl');
    $.ajax({
      url:url,
      type:'POST',
      data:{id:id,nav:nav},
      dataType:'json',
      success:function(data){
        // console.log(data);
        if(data.code == 1){
          layer.msg(data.msg,{
            icon:6,
            time:500
          },function(){
            // window.location.reload();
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