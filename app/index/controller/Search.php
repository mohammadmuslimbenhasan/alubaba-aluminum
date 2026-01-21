<?php
namespace app\index\controller;

use app\model\Article as ArticleModel;
use think\facade\Config;
use think\facade\View;
use think\Request;

class Search extends Base
{
    public function index(Request $request)
    {
        // 获取输入内容
        $keywords = $request->get('keywords');
        View::assign('keywords', $keywords);
        $data = ArticleModel::where('title', 'like', '%'.$keywords.'%')->order('create_time desc, id desc')
                ->paginate(['list_rows'=>12,'query'=>['keywords'=>$keywords]]);
        View::assign('data', $data);
        // 定义type变量
        $type['id'] = '';
        $type['title'] = $keywords;
        $topid = '999';
        View::assign('topid', $topid);
        $toptitle = $keywords;
        View::assign('type', $type);
        // 网站类型检测
        if (Config::get('app.web_type') == 2){ // 1：响应式网站；2：电脑站手机站独立；
            // 手机站检测
            if ($this->request->isMobile()){
                return View::fetch('index_m');
            }else{
                return View::fetch();
            }
        }else{
            return View::fetch();
        }
    }
}
