<?php
namespace app\index\controller;

use app\model\Arctype as ArctypeModel;
use app\model\Pic as PicModel;
use app\model\Banner as BannerModel;
use app\model\Syscon as SysconModel;
use app\model\Links as LinksModel;
use app\model\Record as RecordModel;
use app\BaseController;
use think\facade\View;
use think\Response;
use think\facade\Request;

class Base extends BaseController
{
    protected function initialize()
    {
        // 非必要调用
        // banner
        // View::assign('banner', BannerModel::where('bannertype_id', 1)->where('status', 1)->order('sort', 'asc')->select());
        // View::assign('litbanner', BannerModel::where('bannertype_id', 2)->where('status', 1)->order('sort', 'asc')->select());
        // 获取友情链接
        View::assign('links', LinksModel::where('status',1)->field('title,linkurl')->select());
        // 必要调用
        // 当前路径检测
        $pathinfo = Request::pathinfo();
        $pathinfo = '/' . $pathinfo;
        View::assign('pathinfo', $pathinfo);
        // 获取网站参数
        View::assign('syscon', SysconModel::select()->column('value', 'field'));
        // 获取常用图片
        View::assign('pic', PicModel::column('litpic', 'field'));
        // 全站导航调用
        $arctypes = ArctypeModel::where('nav', 1)->where('status', 1)->order('sort', 'asc')->column('*','id');
        // 返回所有栏目
        View::assign('arctypes', $arctypes);
        $navnew = [];
        $num = 0;
        // 一级导航获取
        foreach ($arctypes as $key => $item){
            if($item['pid'] == 0){
                $navnew[$num] = $item;
                $navnew[$num]['son'] = [];
                $num++;
                unset($arctypes[$key]);
            }
        }
        // 二级导航获取
        if(count($arctypes) > 0){ 
            foreach ($navnew as $key => $item){
                $num = 0;
                foreach ($arctypes as $k => $v){
                    if($item['id'] == $v['pid']){               
                        $navnew[$key]['son'][$num] = $v;
                        $navnew[$key]['son'][$num]['son'] = [];
                        $num++;
                        unset($arctypes[$k]);
                    }
                } 
            }
        }
        // 三级导航获取
        if(count($arctypes) > 0){ 
            foreach ($navnew as $key => $item){
                foreach ($item['son'] as $key1 => $item1){
                    $num = 0;
                    foreach ($arctypes as $k => $v){
                        if($item1['id'] == $v['pid']){               
                            $navnew[$key]['son'][$key1]['son'][$num] = $v;
                            $navnew[$key]['son'][$key1]['son'][$num]['son'] = [];
                            $num++;
                            unset($arctypes[$k]);
                        }
                    } 
                }
            }
        }
        // 四级导航获取
        if(count($arctypes) > 0){ 
            foreach ($navnew as $key => $item){
                foreach ($item['son'] as $key1 => $item1){
                    foreach ($item1['son'] as $key2 => $item2){
                        $num = 0;
                        foreach ($arctypes as $k => $v){
                            if($item2['id'] == $v['pid']){               
                                $navnew[$key]['son'][$key1]['son'][$key2]['son'][$num] = $v;
                                $navnew[$key]['son'][$key1]['son'][$key2]['son'][$num]['son'] = [];
                                $num++;
                                unset($arctypes[$k]);
                            }
                        } 
                    } 
                }
            }
        }
        View::assign('nav', $navnew);
    }
    // API标准结构
    protected function api($data, string $msg = '数据获取成功', int $code = 1, string $type = 'json') : Response
    {
        // 标准api结构生成
        $result = [
            // 状态码
            'code' => $code,
            // 消息
            'msg'  => $msg,
            // 数据
            'data' => $data
        ];
        // 返回api接口
        return Response::create($result, $type);
    }
    // 手动跳转
    // return $this->jump('测试跳转','/', 0);
    public function jump($msg, $url = '/', $code = 0)
    {
        $data['code'] = $code;
        $data['msg'] = $msg;
        $data['url'] = $url;
        View::assign('data', $data);
        if($code == 0){
            return View::fetch('/jump/error');
        }
        if($code == 1){
            return View::fetch('/jump/success');
        }
        return View::fetch('/jump/index');
    }
    // 写入日志
    public function record($title, $mark, $type, $json1 = '', $json2 = '')
    {
        $data['user_id'] = session('user.id');
        $data['title'] = $title; 
        $data['mark'] = $mark;
        $data['type'] = $type;
        if ($json1 != null) {
            $data['json1'] = json_encode($json1);
        }
        if ($json2 != null) {
            $data['json2'] = json_encode($json2);
        }
        $data['ip'] = request()->ip();
        RecordModel::create($data);
    }
    // 方法不存在的错误
    public function __call($name, $arguments){
        return $this->jump('资源不存在~~FF~~');
    }
}
