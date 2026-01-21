<?php

namespace app\index\controller;

use app\model\Article as ArticleModel;
use app\model\Arctype as ArctypeModel;
use app\model\Links as LinksModel;
use app\model\Pic as PicModel;
use app\model\Banner as BannerModel;
use think\facade\Config;
use think\facade\View;
use think\Request;
use think\facade\Cache;

class Index extends Base
{
    public function index()
    {
        // 获取友情链接
        // View::assign('links', LinksModel::where('status',1)->field('title,linkurl')->select());
        // banner
        View::assign('banner', BannerModel::where('bannertype_id', 1)->where('status', 1)->order('sort', 'asc')->select());
        // 推荐文章
        View::assign('state', ArticleModel::where('state', 1)->where('status', 1)->limit(10)->order('create_time desc, id desc')->select());
        // 仓储设备
        View::assign('art3', ArticleModel::where('arctype_id', 3)->where('status', 1)->limit(4)->order('create_time desc, id desc')->select());
        // 应用领域
        // View::assign('art4', ArticleModel::where('arctype_id', 4)->where('status', 1)->limit(6)->order('create_time desc, id desc')->select());
        // 公司资质
        View::assign('art5', ArticleModel::where('arctype_id', 5)->where('status', 1)->limit(3)->order('create_time desc, id desc')->select());
        // 新闻中心
        View::assign('art6', ArticleModel::whereIn('arctype_id', '6,8,9,33,34,35')->where('status', 1)->limit(4)->order('create_time desc, id desc')->select());
        // 新闻子栏目
        // View::assign('art8', ArticleModel::where('arctype_id', 8)->where('status', 1)->limit(3)->order('create_time desc, id desc')->select());
        // View::assign('art9', ArticleModel::where('arctype_id', 9)->where('status', 1)->limit(3)->order('create_time desc, id desc')->select());
        View::assign('art10', ArticleModel::where('arctype_id', 10)->where('status', 1)->limit(3)->order('create_time desc, id desc')->select());
        // 公司相册
        View::assign('art34', ArticleModel::where('arctype_id', 34)->where('status', 1)->limit(8)->order('create_time desc, id desc')->select());
        // 定义type, topid, toptitle变量
        // 首页arctype_id=0
        $arctype['id'] = 0;
        $arctype['title'] = '网站首页';
        View::assign('arctype', $arctype);
        // $type['id'] = 0;
        // View::assign('type', $type);
        // 首页topid=0
        View::assign('topid', 0);
        // $toptitle = '网站首页';
        // View::assign('toptitle', $toptitle);
        // 网站类型检测
        if (Config::get('app.web_type') == 2) { // 1：响应式网站；2：电脑站手机站独立；
            // 手机站检测
            if ($this->request->isMobile()) {
                // banner
                View::assign('litbanner', BannerModel::where('bannertype_id', 2)->where('status', 1)->order('sort', 'asc')->select());
                return View::fetch('index_m');
            } else {
                return View::fetch();
            }
        } else {
            return View::fetch();
        }
    }
}
