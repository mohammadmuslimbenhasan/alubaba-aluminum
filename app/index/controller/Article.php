<?php
namespace app\index\controller;

use app\model\Article as ArticleModel;
use app\model\Arctype as ArctypeModel;
use think\facade\Config;
use think\facade\View;

class Article extends Base
{
    public function index($url, $id)
    {
        // 检测ID是否是整数
        if (!is_numeric($id) || floor($id) != $id){
            return redirect('/error');
        }
        // 获取文章数据
        $data = ArticleModel::find($id);
        //文章是否存在
        if (is_null($data)){
            return redirect('/error');
        }
        // 页面跳转
        if ($data['linkurl'] != null) {
            return redirect($data['linkurl']);
        }
        // 处理多图
        if ($data['litpics'] != null){
            $data['litpics'] = json_decode($data['litpics']);
        }
        View::assign("data", $data);
        // 相关产品获取
        View::assign('other', ArticleModel::where('arctype_id', $data['arctype_id'])->where('id','<>',$data['id'])->order('create_time desc, id desc')->limit(4)->select());
        // click 字段加 1
        ArticleModel::where('id', $id)->inc('click')->update();
        // 获取栏目数据
        $arctype = ArctypeModel::where('id', $data['arctype_id'])->find()->toArray();
        View::assign("type", $arctype);
        View::assign('arctype', $arctype);
        // 获取topid
        if ($arctype['pid'] == 0) {
            $topid = $arctype['id'];
        }else{
            $one = ArctypeModel::where('id', $arctype['pid'])->find();
            if ($one['pid'] == 0) {
                $topid = $one['id'];
            }else{
                $topid = $one['pid'];
            }
        }
        View::assign('topid', $topid);
        // 面包屑导航
        View::assign('posnav', positionarctype($arctype['id']));
        // 上一篇下一篇
        $prev=ArticleModel::where('arctype_id', $arctype['id'])->where('status', 1)->where('id','<',$id)->order('id','desc')->limit(1)->find();
        $next=ArticleModel::where('arctype_id', $arctype['id'])->where('status', 1)->where('id','>',$id)->order('id','asc')->limit(1)->find();
        View::assign(['prev' => $prev,'next' => $next]);
        // 网站类型检测
        if (Config::get('app.web_type') == 2){ // 1：响应式网站；2：电脑站手机站独立；
            // 手机站检测
            if ($this->request->isMobile()){
                $temp = $arctype['temparticle']."_m";
                return View::fetch($temp);
            }else{
                return View::fetch($arctype['temparticle']);
            }
        }else{
            return View::fetch($arctype['temparticle']);
        }  
    }
}
