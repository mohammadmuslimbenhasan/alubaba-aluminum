<?php /*a:5:{s:60:"/www/wwwroot/sd7.hdcms.top/app/admin/view/message/index.html";i:1767708883;s:58:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/head.html";i:1767746253;s:61:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/authnav.html";i:1748593824;s:58:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/page.html";i:1725350028;s:60:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/footer.html";i:1725541954;}*/ ?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <title>留言列表</title>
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
          <a class="layui-btn layuiadmin-btn-list layui-btn-danger isread" dataurl="/<?php echo htmlentities($path); ?>/message/allread">全部标记已读</a>
          <button class="layui-btn layui-btn-primary total-btn">共：<span><?php echo htmlentities($data->total()); ?></span> 条</button>
          <form class="layui-form search-box">
            <div class="layui-inline">
              <label class="layui-form-label">选择时间：</label>
              <div class="layui-input-inline">
                <input type="text" name="time" class="layui-input" id="time" placeholder="请选择日期" readonly="readonly"
                  value="<?php echo htmlentities($keys['time']); ?>">
              </div>
            </div>
            <div class="layui-inline">
              <input type="text" name="keywords" placeholder="请输入关键词" class="layui-input keywords"
                value="<?php echo htmlentities($keys['keywords']); ?>">
            </div>
            <button class="layui-btn" lay-submit="">搜 索</button>
            <a class="layui-btn" href="/<?php echo htmlentities($path); ?>/message">返回</a>
          </form>
        </div>
        <div class="layui-card-body">
          <form class="layui-form" method="post">
            <table class="layui-table">
              <colgroup>
                <col width="50">
                <col>
              </colgroup>
              <thead>
                <tr>
                  <th><input type="checkbox" name="layTableCheckbox" lay-skin="primary" lay-filter="layTableAllChoose">
                  </th>
                  <th>ID</th>
                  <th>姓名</th>
                  <!-- <th>电话</th> -->
                  <th>邮箱</th>
                  <th>留言内容</th>
                  <th>留言时间</th>
                  <th>IP地址</th>
                  <th>状态</th>
                  <th>操作</th>
                </tr>
              </thead>
              <?php foreach($data as $key=>$item): ?>
              <tbody>
                <tr>
                  <td><input type="checkbox" class="checkbox" name="layTableCheckbox[]" value="<?php echo htmlentities($item['id']); ?>"
                      lay-skin="primary"></td>
                  <td><?php echo htmlentities($item['id']); ?></td>
                  <td><?php echo htmlentities($item['name']); ?></td>
                  <!-- <td><?php echo htmlentities($item['tell']); ?></td> -->
                  <td><?php echo htmlentities($item['email']); ?></td>
                  <td><?php echo htmlentities($item['message']); ?></td>
                  <td><?php echo htmlentities(date("Y-m-d H:i:s",!is_numeric($item['create_time'])? strtotime($item['create_time']) : $item['create_time'])); ?></td>
                  <td><?php echo htmlentities($item['ip']); ?></td>
                  <td><?php if($item['type'] == 0): ?><span class="red">未读</span><?php else: ?>
                    <span class="green">已读</span><?php endif; ?>
                  </td>
                  <td class="czbtnbox">
                    <?php if($item['type'] == 0): ?>
                    <a class="layui-btn layui-btn-danger layui-btn-sm isread"
                      dataurl="/<?php echo htmlentities($path); ?>/message/isread/<?php echo htmlentities($item['id']); ?>"><i class="layui-icon layui-icon-ok"></i>标记已读</a>
                    <?php else: ?>
                    <button type="button" class="layui-btn layui-btn-sm layui-btn-disabled"><i
                        class="layui-icon layui-icon-face-smile-fine"></i>已经阅读</button>
                    <?php endif; ?>
                    <a class="layui-btn layui-btn-danger layui-btn-sm del" href="/<?php echo htmlentities($path); ?>/message/<?php echo htmlentities($item['id']); ?>"><i
                        class="layui-icon layui-icon-delete"></i>删除</a>
                  </td>
                </tr>
              </tbody>
              <?php endforeach; ?>
            </table>
            <!-- 分页 -->
            <div class="layui-box layui-laypage layui-laypage-default">
  <div class="pagess"><?php echo $data; ?></div>
</div>
            <div class="deleteall">
              <input type="hidden" name="db" value="message">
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
</body>

</html>