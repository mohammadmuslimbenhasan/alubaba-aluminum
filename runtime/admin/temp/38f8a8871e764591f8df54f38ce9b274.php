<?php /*a:6:{s:60:"/www/wwwroot/sd7.hdcms.top/app/admin/view/article/index.html";i:1727614990;s:58:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/head.html";i:1767746253;s:61:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/authnav.html";i:1748593824;s:59:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/total.html";i:1725757342;s:58:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/page.html";i:1725350028;s:60:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/footer.html";i:1725541954;}*/ ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>文章管理</title>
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
        <a class="layui-btn layuiadmin-btn-list" href="/<?php echo htmlentities($path); ?>/arctype">返回栏目</a>
        <a class="layui-btn layui-btn-normal" href="/<?php echo htmlentities($path); ?>/recpos">推荐位</a>
        <a class="layui-btn layui-btn-danger" href="/<?php echo htmlentities($path); ?>/article/create?arctype_id=<?php echo htmlentities($keys['arctype_id']); ?>"><i class="layui-icon layui-icon-addition"></i>添加文章</a>
        <button class="layui-btn layui-btn-primary total-btn">共：<span><?php echo htmlentities($data->total()); ?></span>  条</button>
        <form  class="layui-form search-box">
          <div class="layui-inline">
            <select name="arctype_id">
              <option  value="" selected>所有栏目</option>
              <?php foreach($datatype as $item): if($item->getData('type') != 5): ?>
              <option value="<?php echo htmlentities($item['id']); ?>" <?php if($item['id'] == $keys['arctype_id']): ?>selected<?php endif; ?>><?php if($item['level'] != 0): ?>|<?php else: ?><?php endif; ?><?php echo str_repeat('-',$item['level']*4)?><?php echo htmlentities($item['title']); ?></option>
              <?php endif; ?>
              <?php endforeach; ?>
            </select>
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
          <a class="layui-btn" href="/<?php echo htmlentities($path); ?>/article">返回</a>
        </form>
      </div>
      <div class="layui-card-body">
        <form  class="layui-form" method="post">
          <table class="layui-table display" id="table_id_example">
            <colgroup>
              <col width="50">
              <col width="100">
              <col>
            </colgroup>
            <thead>
              <tr>
                <th><input type="checkbox" name="layTableCheckbox" lay-skin="primary" lay-filter="layTableAllChoose"></th>
                <th>ID</th>
                <th>文章标题</th>
                <th>所属栏目</th>
                <th>跳转</th>
                <th>作者</th>
                <th>点击量</th>
                <th>缩略图</th>
                <th>创建时间</th>
                <th>是否推荐</th>
                <th class="w100">状态</th>
                <th>操作</th>
              </tr> 
            </thead>
            <?php foreach($data as $key=>$item): ?>
            <tbody>
              <tr>
                <td><input type="checkbox" class="checkbox" name="layTableCheckbox[]" value="<?php echo htmlentities($item['id']); ?>" lay-skin="primary"></td>
                <td><?php echo htmlentities($item['id']); ?></td>
                <td class="tl"><?php echo mb_substr($item['title'],0,15,'utf-8'); if(mb_strlen($item['title'])>15){echo '...';} ?></td>
                <td><?php echo htmlentities($item->arctype['title']); ?></td>
                <td><?php if($item['linkurl'] != null): ?><a href="<?php echo htmlentities($item['linkurl']); ?>" target="_blank" class="red">跳转</a><?php else: ?>无<?php endif; ?></td>
                <td><?php echo htmlentities($item['writer']); ?></td>
                <td><?php echo htmlentities($item['click']); ?></td>
                <td><?php if(($item['litpic'] != null)): ?><img src="<?php echo htmlentities($item['litpic']); ?>" widtd="50px" height="30px" alt=""><?php else: ?>无<?php endif; ?></td>
                <td><?php echo htmlentities($item['create_time']); ?></td>
                <td class="layui-form"><input type="checkbox" name="state" lay-skin="switch" dataurl="/<?php echo htmlentities($path); ?>/article/state/<?php echo htmlentities($item['id']); ?>" dataid="<?php echo htmlentities($item['id']); ?>" lay-filter="state" state="<?php echo htmlentities($item['state']); ?>" lay-text="推荐|不推荐" <?php if($item['state'] == 1): ?>checked<?php endif; ?>></td>
                <td class="layui-form"><input type="checkbox" name="status" lay-skin="switch" dataurl="/<?php echo htmlentities($path); ?>/article/status/<?php echo htmlentities($item['id']); ?>" dataid="<?php echo htmlentities($item['id']); ?>" lay-filter="status" status="<?php echo htmlentities($item['status']); ?>" lay-text="显示|隐藏" <?php if($item['status'] == 1): ?>checked<?php endif; ?>></td>
                <td class="czbtnbox">
                  <a class="layui-btn layui-btn-normal layui-btn-sm" href="/<?php echo htmlentities($path); ?>/article/<?php echo htmlentities($item['id']); ?>/edit"><i class="layui-icon layui-icon-edit"></i>编辑</a>
                  <a class="layui-btn layui-btn-danger layui-btn-sm del" href="/<?php echo htmlentities($path); ?>/article/<?php echo htmlentities($item['id']); ?>" lay-event="del"><i class="layui-icon layui-icon-delete"></i>删除</a></td>
              </tr>
            </tbody>
            <?php endforeach; ?>
          </table>
          <div class="bottom-left-box">
            <div class="layui-inline fl">
              <select name="arctype_id">
                <option value="0" selected>所有栏目</option>
                <?php foreach($datatype as $item): if($item->getData('type') != 5): ?>
                <option value="<?php echo htmlentities($item['id']); ?>" <?php if($item['id'] == $keys['arctype_id']): ?>selected<?php endif; ?>><?php if($item['level'] != 0): ?>|<?php else: ?><?php endif; ?><?php echo str_repeat('-',$item['level']*4)?><?php echo htmlentities($item['title']); ?></option>
                <?php endif; ?>
                <?php endforeach; ?>
              </select>
            </div>
            <button class="layui-btn fl" id="move" lay-submit="">移 动</button>
            <div class="layui-inline">
              <select name="recpos_id">
                <option value="0" selected>选择推荐位</option>
                <?php foreach($recpos as $item): ?>
                <option value="<?php echo htmlentities($item['id']); ?>"><?php echo htmlentities($item['title']); ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <button class="layui-btn" id="recpos" lay-submit="">添 加</button>
          </div>
          <div class="clear"></div>
          <!-- 分页 -->
          <div class="layui-box layui-laypage layui-laypage-default">
  <div class="pagess"><?php echo $data; ?></div>
</div>
          <div class="deleteall">
            <input type="hidden" name="db" value="article">
            <button class="layui-btn layui-btn-danger" id="deleteall" dataurl="/<?php echo htmlentities($path); ?>/pub/deleteall">批量删除</button>
          </div>
          <div class="clear"></div>
        </form>
        <div class="clear"></div>
      </div>
    </div>
    <!-- 内容主体区域 -->
  </div>
</div>
<script src="/static/js/jquery.min.js"></script>
<script src="/static/js/all.js"></script>
<script src="/static/layui/layui.js" ></script>
<script>
  // 提交推荐数据
  $(function(){
    $('#recpos').click(function(){
      $.ajax({
        url:"/<?php echo htmlentities($path); ?>/recposdata/add",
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
              // 完成后刷新页面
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
  $(function(){
    $('#move').click(function(){
      $.ajax({
        url:"/<?php echo htmlentities($path); ?>/article/move",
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
              // 完成后刷新页面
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
<script>
//ajax+layui修改推荐
layui.use(['form'], function () { // 自动化加载
  var form = layui.form;
  form.on('switch(state)', function(data){
    var _this = $(this);
    var x = data.elem.checked;//判断开关状态
    if(x == false){
      var state = 0;
    }else{
      var state = 1;
    }
    var id = $(this).attr('dataid');
    var url = $(this).attr('dataurl');
    $.ajax({
      url:url,
      type:'POST',
      data:{id:id,state:state},
      dataType:'json',
      success:function(data){
        // console.log(data);
        if(data.code == 1){
          layer.msg(data.msg,{
            icon:6,
            time:500
          },function(){
            // 完成后刷新页面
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