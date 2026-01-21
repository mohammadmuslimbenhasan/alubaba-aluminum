<?php
namespace app\index\controller;

use app\model\Arctype as ArctypeModel;
use app\model\Article as ArticleModel;
use think\facade\Config;
use think\facade\View;

class Arctype extends Base
{
    public function index($url)
    {
        // 检测ID是否是整数
        // if (!is_numeric($id) || floor($id) != $id){
        //     return redirect('/error');
        // }
    	// 获取当前栏目信息
    // 	halt($url);
        $arctype = ArctypeModel::where('url', $url)->find();
        //栏目是否存在
        if (is_null($arctype)){
            return redirect('/error');
        }
        $id = $arctype['id'];
        $arctype = $arctype->toArray();
        View::assign('type', $arctype);
        View::assign('arctype', $arctype);
        // 栏目跳转
        if ($arctype['linkurl'] != null) {
            return redirect($arctype['linkurl']);
        }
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
        View::assign('posnav', positionarctype($id));
        // 文章获取
        if ($arctype['type'] != 5) {
            $sonid = ArctypeModel::where('pid', $id)->column('id');
            if ($sonid == null) {
                $where['arctype_id'] = $id;
            }else{
                $arctype_id[] = $id;
                foreach ($sonid as $key => $value) {
                    $arctype_id[] = $value;
                    $sonsid = ArctypeModel::where('pid', $value)->where('status', 1)->column('id');
                    if ($sonsid != null){
                        foreach ($sonsid as $k => $v) {
                            $arctype_id[] = $v;
                        }
                    }
                }
                $where['arctype_id'] = $arctype_id;
            }
        }
        // 网站类型检测
        if (Config::get('app.web_type') == 2){ // 1：响应式网站；2：电脑站手机站独立；
            // 手机站检测
            if ($this->request->isMobile()){
                $temp = $arctype['temparctype']."_m";
                // 手机站获取文章
                if ($arctype['type'] != 5) {
                    View::assign('data', ArticleModel::where($where)->where('status', 1)->order('create_time desc, id desc')->paginate(12));
                }
                return View::fetch($temp);
            }else{
                // 电脑站获取文章
                if ($arctype['type'] != 5) {
                    View::assign('data', ArticleModel::where($where)->where('status', 1)->order('create_time desc, id desc')->paginate(12));
                }
                return View::fetch($arctype['temparctype']);
            }
        }else{
            // 响应式网站获取文章
            if ($arctype['type'] != 5) {
                View::assign('data', ArticleModel::where($where)->where('status', 1)->order('create_time desc, id desc')->paginate(12));
            }
            return View::fetch($arctype['temparctype']);
        }
    }
}
