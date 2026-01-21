<?php /*a:14:{s:59:"/www/wwwroot/sd7.hdcms.top/app/admin/view/article/edit.html";i:1767705301;s:58:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/head.html";i:1767746253;s:61:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/authnav.html";i:1748593824;s:57:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/ide.html";i:1725667408;s:60:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/titlee.html";i:1725781364;s:61:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/litpice.html";i:1725781878;s:62:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/litpicse.html";i:1725663356;s:59:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/desce.html";i:1725781400;s:59:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/bodye.html";i:1725781558;s:60:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/footer.html";i:1725541954;s:61:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/ueditor.html";i:1725433884;s:66:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/uploadlitpic.html";i:1725432804;s:67:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/uploadlitpics.html";i:1725451762;s:65:"/www/wwwroot/sd7.hdcms.top/app/admin/view/common/uploadvideo.html";i:1725457412;}*/ ?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <title>修改文章</title>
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
        <div class="layui-card-header box-header">修改文章</div>
        <div class="layui-card-body">
          <form class="layui-form">
            <input type="hidden" name="id" value="<?php echo htmlentities($data['id']); ?>">
            <div class="layui-form-item layui-col-xl3">
              <label class="layui-form-label">所属栏目：</label>
              <div class="layui-input-block">
                <select name="arctype_id">
                  <?php foreach($datatype as $key=>$item): ?>
                  <option value="<?php echo htmlentities($item['id']); ?>" <?php if($item['id']==$data['arctype_id']): ?> selected<?php endif; ?>><?php if($item['level'] != 0): ?>|<?php else: ?><?php endif; ?>
                    <?php echo str_repeat('-',$item['level']*4)?><?php echo htmlentities($item['title']); ?>
                  </option>
                  <?php endforeach; ?>
                </select>
              </div>
            </div>
            <div class="layui-form-item layui-col-xl8">
  <label class="layui-form-label">文章标题：</label>
  <div class="layui-input-block">
    <input type="text" name="title" lay-verify="" autocomplete="off" placeholder="请输入标题" class="layui-input" value="<?php echo htmlentities($data['title']); ?>">
  </div>
</div>
            <div class="layui-form-item layui-col-xl8">
              <label class="layui-form-label">关键词：</label>
              <div class="layui-input-block">
                <input type="text" name="keywords" lay-verify="required" autocomplete="off" placeholder="请输入文章关键词"
                  class="layui-input" value="<?php echo htmlentities($data['keywords']); ?>">
              </div>
            </div>
            <?php if($url_type == 11): ?>
            <div class="layui-form-item layui-col-xl3">
              <label class="layui-form-label">URL地址：</label>
              <div class="layui-input-block">
                <input type="text" name="url" placeholder="自定义url地址" class="layui-input" value="<?php echo htmlentities($data['url']); ?>">
              </div>
            </div>
            <?php endif; ?>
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
            <div class="layui-form-item">
              <div class="layui-inline">
                <label class="layui-form-label">点击量：</label>
                <div class="layui-input-inline">
                  <input type="tel" name="click" autocomplete="off" class="layui-input" value="<?php echo htmlentities($data['click']); ?>">
                </div>
              </div>
              <div class="layui-inline">
                <label class="layui-form-label">作者：</label>
                <div class="layui-input-inline">
                  <input type="text" name="writer" autocomplete="off" class="layui-input" value="<?php echo htmlentities($data['writer']); ?>">
                </div>
              </div>
              <div class="layui-inline">
                <label class="layui-form-label">发布时间：</label>
                <div class="layui-input-inline">
                  <input type="text" name="create_time" id="create_time" required lay-verify="required"
                    placeholder="请选择时间" autocomplete="off" class="layui-input" value="<?php echo htmlentities($data['create_time']); ?>">
                </div>
              </div>
              <div class="layui-inline">
                <label class="layui-form-label">来源：</label>
                <div class="layui-input-inline">
                  <input type="text" name="laiyuan" autocomplete="off" class="layui-input" value="<?php echo htmlentities($data['laiyuan']); ?>">
                </div>
              </div>
            </div>
            <div class="layui-form-item" id="pics">
  <div class="layui-form-label">多图上传：</div>
  <div class="layui-input-block wbf80">
    <div class="layui-upload">
      <button type="button" class="layui-btn layui-btn-normal pull-left litpics"><i class="layui-icon layui-icon-upload"></i>多图上传</button>
      <div class="pic-more">
        <ul class="pic-more-upload-list" id="slide-pc-priview">
          <?php if($data['litpics'] != null): foreach($data['litpics'] as $key => $item): ?>
          <li class="item_img"><div class="operate"><i class="toleft layui-icon"></i><i class="toright layui-icon"></i><i  class="close layui-icon"></i></div><img src="<?php echo htmlentities($item); ?>" class="img" ><input type="hidden" name="litpics[]" value="<?php echo htmlentities($item); ?>"/></li>
          <?php endforeach; ?>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </div>
</div>
            <div class="layui-form-item layui-form-text layui-col-xl10">
  <label class="layui-form-label">文章摘要：</label>
  <div class="layui-input-block">
    <textarea name="desc" id="desc" placeholder="请输入内容" class="layui-textarea" ><?php echo htmlentities($data['desc']); ?></textarea>
  </div>
</div>
            <div class="layui-form-item layui-form-text body layui-col-xl10">
  <label class="layui-form-label">文章内容</label>
  <div class="layui-input-block">
    <textarea name="body" id="body" placeholder="请输入内容" class="layui-textarea mh1000"><?php echo htmlentities($data['body']); ?></textarea>
  </div>
</div>
<div class="clear"></div>
            <div class="line-footer"></div>
            <div class="layui-footer footer-btn">
              <button class="layui-btn" id="update" dataurl="/<?php echo htmlentities($path); ?>/article/<?php echo htmlentities($data['id']); ?>">立即提交</button>
              <button type="reset" class="layui-btn layui-btn-primary">重置</button>
              <a class="layui-btn" href="javascript:void(0)" onclick="history.back();">返回</a>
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
  <!-- 配置文件 -->
<script type="text/javascript" src="/static/ueditor/ueditor.config.js"></script>
<!-- 编辑器源码文件 -->
<script type="text/javascript" src="/static/ueditor/ueditor.all.js"></script>
<script type="text/javascript" charset="utf-8" src="/static/ueditor/135editor.js"></script>
<script>
//实例化编辑器
var ue = UE.getEditor('body',{autoFloatEnabled:false});
// 滚动事件
$(window).scroll(function(){
  var onbody = window.scrollY;
  var container = $("#body").offset().top;
  var width = $("#body").outerWidth(true);
  if (onbody >= container - 50) {
    $('.layui-header ul').css('display', 'none')
    $('.layui-header').css('z-index', '0')
    // 需要修改body和宽度
    $('.body .edui-editor-toolbarbox').css('position','fixed')
    $('.body .edui-editor-toolbarbox').css('z-index','100000')
    $('.body .edui-editor-toolbarbox').css('top','0')
    $('.body .edui-editor-toolbarbox').css('width', width)
    $('.body .edui-editor-iframeholder').css('padding-top', 0)
  }else{
    $('.layui-header ul').css('display', 'block')
    $('.layui-header').css('z-index', '1000')
    // 需要修改body
    $('.body .edui-editor-toolbarbox').css('position','')
    $('.body .edui-editor-toolbarbox').css('top','')
    $('.body .edui-editor-iframeholder').css('padding-top', '0')
  }
});
</script>
  <script>
// layui单图上传litipic
layui.use('upload', function(){
  var upload = layui.upload;
  //执行实例
  var uploadInst = upload.render({
    elem: '.litpic' //绑定元素
    ,url: '/<?php echo htmlentities($path); ?>/uploadlitpic' //上传接口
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
  <script>
// layui多图上传litipics
layui.use('upload', function(){
  var upload = layui.upload;
  var litpics = [];
  //执行实例
  var uploadInst = upload.render({
    elem: '.litpics' //绑定元素
    ,url: '/<?php echo htmlentities($path); ?>/uploadlitpic' //上传接口
    ,accept: 'images' //允许上传的文件类型
    ,number: 100 //上传的数量
    ,size: 10240 //文件大小（KB）
    ,exts: 'jpg|png|jpeg' // 文件格式
    ,multiple: true //是否允许选择多个文件
    ,auto: true //选定文件后是否自动上传
    ,choose: function(obj) {
      var files = this.files = obj.pushFile(); //将每次选择的文件追加到文件队列
    }
    ,before: function(obj) {
      layer.msg('图片上传中...', {
          icon: 16,
          shade: 0.01,
          time: 0
        });
    }
    ,done: function(res,index){
      delete this.files[index]//移除队列中文件 ---这很重要防止之前的图片重复上传
      // 获取indexid并组合数组
      var num = index.indexOf('-');
      var id = index.substring(num + 1);
      var arr = [];
      arr.id = id;
      arr.msg = res.msg;
      arr.filename = res.filename;
      litpics.push(arr);
      if(res.status == 0) {
        return layer.msg(res.msg);
      }
    }
    ,allDone: function(obj){ //多文件上传完毕后的状态回调
      // 数组排序
      litpics.sort((a, b) => {
        if (a.id < b.id) {
          return -1;
        }
        if (a.id > b.id) {
          return 1;
        }
        return 0;
      });
      litpics.forEach((item, index) => {
        $('#slide-pc-priview').append('<li class="item_img"><div class="operate"><i class="toleft layui-icon"></i><i class="toright layui-icon"></i><i  class="close layui-icon"></i></div><img src="' + item.msg + '" class="img" ><input type="hidden" name="litpics[]" value="' + item.msg + '" /></li>');
      });
      litpics = []; // 清空lipics
      layer.close(layer.msg()); //关闭上传提示窗口
    }
  });
});
//点击多图上传的X,删除当前的图片    
$("body").on("click",".close",function(){
  $(this).closest("li").remove();
});
//多图上传点击<>左右移动图片
$("body").on("click",".pic-more ul li .toleft",function(){
  var li_index=$(this).closest("li").index();
  if(li_index>=1){
    $(this).closest("li").insertBefore($(this).closest("ul").find("li").eq(Number(li_index)-1));
  }
});
$("body").on("click",".pic-more ul li .toright",function(){
  var li_index=$(this).closest("li").index();
  $(this).closest("li").insertAfter($(this).closest("ul").find("li").eq(Number(li_index)+1));
});
</script>
  <script>
// layui视频上传video
layui.use('upload', function(){
  var upload = layui.upload;
  //执行实例
  var uploadInst = upload.render({
    elem: '.video' //绑定元素
    ,url: '/<?php echo htmlentities($path); ?>/uploadvideo' //上传接口
    ,accept: 'video' //允许上传的文件类型
    ,number: 1 //上传的数量
    ,size: 102400 //文件大小（KB）
    ,exts: 'mp4' // 文件格式
    ,multiple: false //是否允许选择多个文件
    ,before: function(obj) {
      layer.msg('视频上传中...', {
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
      $('#video').attr('value', res.msg);
    }
  });
});
</script>
</body>

</html>