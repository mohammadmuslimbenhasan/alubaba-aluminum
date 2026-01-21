<?php /*a:5:{s:70:"D:\wwwroot\china.alubaba-aluminum.com\app\admin\view\syscon\index.html";i:1725680994;s:69:"D:\wwwroot\china.alubaba-aluminum.com\app\admin\view\common\head.html";i:1767746253;s:72:"D:\wwwroot\china.alubaba-aluminum.com\app\admin\view\common\authnav.html";i:1748593824;s:69:"D:\wwwroot\china.alubaba-aluminum.com\app\admin\view\common\page.html";i:1725350028;s:71:"D:\wwwroot\china.alubaba-aluminum.com\app\admin\view\common\footer.html";i:1725541954;}*/ ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>参数列表</title>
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
        <a class="layui-btn layuiadmin-btn-list" href="/<?php echo htmlentities($path); ?>/syscon/create">添加参数</a>
      </div>
      <div class="layui-card-body">
        <table class="layui-table min-table">
          <colgroup>
            <col width="40">
            <col width="140">
            <col width="800">
            <col width="100">
            <col width="100">
            <col width="100">
            <col width="50">
          </colgroup>
          <thead>
            <tr>
              <th>ID</th>
              <th>参数名称</th>
              <th class="mw250">参数值</th>
              <th>字段名称</th>
              <th>字段类型</th>
              <th>修改时间</th>
              <th>排序</th>
            </tr> 
          </thead>
          <?php foreach($data as $key=>$item): ?>
          <tbody>
            <tr>
              <form class="layui-form " id="form<?php echo htmlentities($item['id']); ?>">
              <td><?php echo htmlentities($item['id']); ?></td>
              <td class="tr"><?php echo htmlentities($item['title']); ?>：</td>
              <?php if(($item['type'] == "textarea")): ?>
              <td><textarea name="value" placeholder="请输入内容" dataurl="/<?php echo htmlentities($path); ?>/syscon/<?php echo htmlentities($item['id']); ?>" dataid="<?php echo htmlentities($item['id']); ?>" class="layui-textarea value"><?php echo htmlentities($item['value']); ?></textarea><?php else: ?>
              <td><input type="text" name="value" value="<?php echo htmlentities($item['value']); ?>" dataurl="/<?php echo htmlentities($path); ?>/syscon/<?php echo htmlentities($item['id']); ?>" dataid="<?php echo htmlentities($item['id']); ?>" class="layui-input value"></td><?php endif; ?>
              <td><?php echo htmlentities($item['field']); ?></td>
              <td><?php echo htmlentities($item['type']); ?></td>
              <td><?php echo htmlentities(date("Y-m-d",!is_numeric($item['update_time'])? strtotime($item['update_time']) : $item['update_time'])); ?></td>
              <td><input type="text" class="layui-input input-sort" name="sort" value="<?php echo htmlentities($item['sort']); ?>" dataid="<?php echo htmlentities($item['id']); ?>" dataurl="/<?php echo htmlentities($path); ?>/syscon/sort/<?php echo htmlentities($item['id']); ?>"></td>
              </form>
            </tr>
          </tbody>
          <?php endforeach; ?>
        </table>
      </div>
      <!-- 分页 -->
      <div class="layui-box layui-laypage layui-laypage-default">
  <div class="pagess"><?php echo $data; ?></div>
</div>
    </div>
    <!-- 内容主体区域 -->
  </div>
</div>
<script src="/static/js/jquery.min.js"></script>
<script src="/static/js/all.js"></script>
<script src="/static/layui/layui.js" ></script>
</body>
</html>