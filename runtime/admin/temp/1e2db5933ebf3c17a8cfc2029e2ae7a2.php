<?php /*a:6:{s:59:"/www/wwwroot/sd7.hdcms.top/app/admin/view/record/index.html";i:1740103562;s:58:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/head.html";i:1744874114;s:61:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/authnav.html";i:1748593824;s:59:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/total.html";i:1725757342;s:58:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/page.html";i:1725350028;s:60:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/footer.html";i:1725541954;}*/ ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>系统日志列表</title>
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
      <li class="fl layui-hide-xs hide-lg hide-bg" lay-unselect>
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
        <button class="layui-btn layui-btn-primary total-btn">共：<span><?php echo htmlentities($data->total()); ?></span>  条</button>
        <form  class="layui-form search-box">
          <div class="layui-inline">
            <label class="layui-form-label">管理员：</label>
            <div class="layui-inline">
              <select name="admin_id" lay-search>
                <option value="" selected>全部管理员</option>
                <?php foreach($admin as $key=>$item): ?>
                <option value="<?php echo htmlentities($item['id']); ?>" <?php if($item['id'] == $keys['admin_id']): ?>selected<?php endif; ?>><?php echo htmlentities($item['name']); ?>-<?php echo htmlentities($item['username']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="layui-inline">
            <label class="layui-form-label">会员：</label>
            <div class="layui-inline">
              <select name="user_id" lay-search>
                <option value="" selected>全部会员</option>
                <?php foreach($user as $key=>$item): ?>
                <option value="<?php echo htmlentities($item['id']); ?>" <?php if($item['id'] == $keys['user_id']): ?>selected<?php endif; ?>><?php echo htmlentities($item['name']); ?>-<?php echo htmlentities($item['username']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="layui-inline">
            <label class="layui-form-label">选择时间：</label>
            <div class="layui-input-inline">
              <input type="text" name="time" class="layui-input" id="time" placeholder="请选择日期" readonly="readonly" value="<?php echo htmlentities($keys['time']); ?>">
            </div>
          </div>
          <div class="layui-inline">
            <input type="text" name="keywords" placeholder="请输入关键词" class="layui-input keywords" value="<?php echo htmlentities($keys['keywords']); ?>">
          </div>
          <button class="layui-btn" lay-submit="">搜 索</button>
          <a class="layui-btn" href="/<?php echo htmlentities($path); ?>/record">返回</a>
        </form>
      </div>
      <div class="layui-card-body">
        <form  class="layui-form" method="post">
          <table class="layui-table">
            <colgroup>
              <col width="50">
              <col>
            </colgroup>
            <thead>
              <tr>
                <th><input type="checkbox" name="layTableCheckbox" lay-skin="primary" lay-filter="layTableAllChoose"></th>
                <th>ID</th>
                <th>类型</th>
                <th>所属用户</th>
                <th>标题</th>
                <th>备注</th>
                <th>详细数据</th>
                <th>之前数据</th>
                <th>IP地址</th>
                <th>记录时间</th>
              </tr> 
            </thead>
            <?php foreach($data as $key=>$item): ?>
            <tbody>
              <tr>
                <td><input type="checkbox" class="checkbox" name="layTableCheckbox[]" value="<?php echo htmlentities($item['id']); ?>" lay-skin="primary"></td>
                <td><?php echo htmlentities($item['id']); ?></td>
                <td><?php echo htmlentities($item['type']); ?></td>
                <td>
                  <?php if($item['admin_id'] != null): ?>
                  <?php echo htmlentities($item->admin['username']); ?>
                  <?php endif; if($item['user_id'] != 0): ?>
                  <?php echo htmlentities($item->user['username']); ?></td>
                  <?php endif; ?>
                <td><?php echo htmlentities($item['title']); ?></td>
                <td><?php echo htmlentities($item['mark']); ?></td>
                <td><?php if($item['json1'] != null): ?><span class="read layui-btn layui-btn-sm" dataurl="/<?php echo htmlentities($path); ?>/record/json1/<?php echo htmlentities($item['id']); ?>">查看详情</span><?php endif; ?></td>
                <td><?php if($item['json2'] != null): ?><span class="read layui-btn layui-btn-sm" dataurl="/<?php echo htmlentities($path); ?>/record/json2/<?php echo htmlentities($item['id']); ?>">查看详情</span><?php endif; ?></td>
                <td><?php echo htmlentities($item['ip']); ?></td>
                <td><?php echo htmlentities($item['create_time']); ?></td>
              </tr>
            </tbody>
            <?php endforeach; ?>
          </table>
          <!-- 分页 -->
          <div class="layui-box layui-laypage layui-laypage-default">
  <div class="pagess"><?php echo $data; ?></div>
</div>
          <!-- 全部删除 -->
          <div class="deleteall">
            <input type="hidden" name="db" value="record">
            <button class="layui-btn layui-btn-danger" id="deleteall" dataurl="/<?php echo htmlentities($path); ?>/pub/deleteall">批量删除</button>
          </div>
          <div class="clear"></div>
        </form>
      </div>
    </div>
    <!-- 内容主体区域 -->
  </div>
</div>
<script src="/static/js/jquery.min.js"></script>
<script src="/static/js/all.js"></script>
<script src="/static/layui/layui.js" ></script>
<script type="text/javascript">
$(".read").click(function(){
  var url = $(this).attr('dataurl');
  layer.open({
   type: 2, //访问链接
   title: '查看详情',
   shadeClose: true,
   shade: 0,
   area: ['1200px', '90%'],
   shadeClose: true,
   content: url, //iframe的url
   offset:'auto',
   end:function(){  
     location.reload();//弹出层关闭后刷新页面
   },
  });   
});
</script>
</body>
</html>