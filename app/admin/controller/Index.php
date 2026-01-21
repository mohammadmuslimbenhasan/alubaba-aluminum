<?php
namespace app\admin\controller;

use app\model\Message as MessageModel;
use app\model\Syscon as SysconModel;
use app\model\Arctype as ArctypeModel;
use app\model\Article as ArticleModel;
use app\model\Region as RegionModel;
use app\model\File as FileModel;
use think\facade\Cookie;
use app\BaseController;
use think\facade\Session;
use think\facade\View;
use think\Request;
use think\Image;

class Index extends Base
{
    public function index()
    {
        $numwzly = MessageModel::where('type', 0)->select()->count();
        View::assign('numwzly', $numwzly);
        return View::fetch();
    }
    // 获取子城市
    public function getcity($id)
    {
        if (request()->isAjax()) {
            $data = RegionModel::where('parent_id', $id)->select();
            return json(['code' => 1, 'msg' => '获取成功', 'data' => $data]);
        } else {
            return $this->error('非法请求！！');
        }
    }
        // litpic上传
        public function uploadlitpic(Request $request)
        {
            // 获取表单上传文件 例如上传了001.jpg
            $file = request()->file('file');
            $filename = $file->getOriginalName();
            $type = $file->getOriginalExtension();
            $size = $file->getSize();
            // 上传图片到本地服务器-系统主目录upload自定义目录pic
            $savename = \think\facade\Filesystem::disk('public')->putFile( 'litpic/' . date('Ym',time()), $file,'uniqid');
            // 替换路径
            $savename = '/uploads/' . str_replace('\\', '/', $savename);
            //获取图片后缀
            $res_extension = $file->extension();
            //  以下类型的图片才可以压缩，gif不行
            if ($res_extension == 'jpg' || $res_extension == 'jpeg' || $res_extension == 'png') {
                // 打开图片
                $image = Image::open(public_path() . $savename);
                // 按照原图的比例生成一个最大为宽度1920，高度2560的缩略图
                $image->thumb(1920, 2560)->save(public_path() . $savename);
            }
            // 文件写入表
            $data['filename'] = $filename;
            $data['url'] = $savename;
            $data['type'] = $type;
            $data['size'] = $size;
            $ret = FileModel::create($data);
            return json(['status' => 1, 'msg' => $savename, 'filename' => $filename, 'type' => $type, 'size' => $size]);
        }
    // pic上传
    public function uploadpic(Request $request)
    {
        // 获取表单上传文件 例如上传了001.jpg
        $file = request()->file('file');
        $filename = $file->getOriginalName();
        $type = $file->getOriginalExtension();
        $size = $file->getSize();
        // 上传图片到本地服务器-系统主目录upload自定义目录pic
        $savename = \think\facade\Filesystem::disk('public')->putFile( 'pic', $file,'uniqid');
        // 替换路径
        $savename = '/uploads/' . str_replace('\\', '/', $savename);
        //获取图片后缀
        $res_extension = $file->extension();
        //  以下类型的图片才可以压缩，gif不行
        if ($res_extension == 'jpg' || $res_extension == 'jpeg' || $res_extension == 'png') {
            // 打开图片
            $image = Image::open(public_path() . $savename);
            // 按照原图的比例生成一个最大为宽度1920，高度2560的缩略图
            $image->thumb(1920, 2560)->save(public_path() . $savename);
        }
        // 文件写入表
        $data['filename'] = $filename;
        $data['url'] = $savename;
        $data['type'] = $type;
        $data['size'] = $size;
        $ret = FileModel::create($data);
        return json(['status' => 1, 'msg' => $savename, 'filename' => $filename, 'type' => $type, 'size' => $size]);
    }
    // banner上传
    public function uploadbanner(Request $request)
    {
        // 获取表单上传文件 例如上传了001.jpg
        $file = request()->file('file');
        $filename = $file->getOriginalName();
        $type = $file->getOriginalExtension();
        $size = $file->getSize();
        // 上传图片到本地服务器-系统主目录upload自定义目录pic
        $savename = \think\facade\Filesystem::disk('public')->putFile( 'banner', $file,'uniqid');
        // 替换路径
        $savename = '/uploads/' . str_replace('\\', '/', $savename);
        //获取图片后缀
        $res_extension = $file->extension();
        //  以下类型的图片才可以压缩，gif不行
        if ($res_extension == 'jpg' || $res_extension == 'jpeg' || $res_extension == 'png') {
            // 打开图片
            $image = Image::open(public_path() . $savename);
            // 按照原图的比例生成一个最大为宽度1920，高度2560的缩略图
            $image->thumb(1920, 2560)->save(public_path() . $savename);
        }
        // 文件写入表
        $data['filename'] = $filename;
        $data['url'] = $savename;
        $data['type'] = $type;
        $data['size'] = $size;
        $ret = FileModel::create($data);
        return json(['status' => 1, 'msg' => $savename, 'filename' => $filename, 'type' => $type, 'size' => $size]);
    }
    // 视频上传
    public function uploadvideo(Request $request)
    {
        // 获取表单上传文件默认file
        $file = request()->file('file');
        $filename = $file->getOriginalName();
        $type = $file->getOriginalExtension();
        $size = $file->getSize();
        // 上传视频到本地服务器-系统主目录upload自定义目录video
        $savename = \think\facade\Filesystem::disk('public')->putFile( 'video/'.date('Ym',time()), $file,'uniqid');
        // 替换路径
        $savename = '/uploads/' . str_replace('\\', '/', $savename);
        // 文件写入表
        $data['filename'] = $filename;
        $data['url'] = $savename;
        $data['type'] = $type;
        $data['size'] = $size;
        $ret = FileModel::create($data);
        return json(['status' => 1, 'msg' => $savename, 'filename' => $filename, 'type' => $type, 'size' => $size]);
    }
    // 文件上传
    public function uploadfile(Request $request)
    {
        // 获取表单上传文件默认file
        $file = request()->file('file');
        $filename = $file->getOriginalName();
        $type = $file->getOriginalExtension();
        $size = $file->getSize();
        // 上传文件到本地服务器-系统主目录upload自定义目录file
        $savename = \think\facade\Filesystem::disk('public')->putFile( 'file/'.date('Ym',time()), $file,'uniqid');
        // 替换路径
        $savename = '/uploads/' . str_replace('\\', '/', $savename);
        // 文件写入表
        $data['filename'] = $filename;
        $data['url'] = $savename;
        $data['type'] = $type;
        $data['size'] = $size;
        $ret = FileModel::create($data);
        return json(['status' => 1, 'msg' => $savename, 'filename' => $filename, 'type' => $type, 'size' => $size]);
    }
    // 清除缓存
    public function clear()
    {
        $file_index = root_path() . "runtime\index";
        if(del_dir(runtime_path()) && del_dir($file_index)){
            Session::clear();
            return json(['code' => 1, 'msg' => '清除缓存成功!']);
        }else{
            return json(['code' => 0, 'msg' => '清除缓存失败!']);
        }
    }
    // 生成sitemap
    public function sitemap()
    {
        // 获取数据
        $host = SysconModel::where('field', 'basehost')->value('value');
        $arctype = ArctypeModel::where('status', 1)->order('id', 'asc')->select()->toArray();
        $article = ArticleModel::where('status', 1)->order('id', 'desc')->select();
        // 生成sitemap.xml
        $xmlmap = '<?xml version="1.0" encoding="utf-8" ?>'."\n";
        $xmlmap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance" xsi:schemaLocation="http://www.sitemaps.org/schemas/sitemap/0.9 http://www.sitemaps.org/schemas/sitemap/0.9/sitemap.xsd">'."\n";
        // 生成首页
        $xmlmap .= "<url>"."\n";
        $xmlmap .= "<loc>".$host.'/'."</loc>"."\n";
        $xmlmap .= "<priority>1.00</priority>"."\n";
        $xmlmap .= "<lastmod>".date("Y-m-d")."</lastmod>"."\n";
        $xmlmap .= "<changefreq>always</changefreq>"."\n";
        $xmlmap .= "</url>"."\n";
        // 生成栏目页
        foreach ($arctype as $item){
            $xmlmap .= "<url>"."\n";
            $xmlmap .= "<loc>".$host.'/'.$item['url'].'.html'."</loc>"."\n";
            $xmlmap .= "<priority>0.80</priority>"."\n";
            $xmlmap .= "<lastmod>".date("Y-m-d")."</lastmod>"."\n";
            $xmlmap .= "<changefreq>always</changefreq>"."\n";
            $xmlmap .= "</url>"."\n";
        }
        // 生成文章页
        foreach ($article as $item){
            $xmlmap .= "<url>"."\n";
            $xmlmap .= "<loc>".$host.'/'.$item->arctype['url'].'/'.$item['id'].'.html'."</loc>"."\n";
            $xmlmap .= "<priority>0.60</priority>"."\n";
            $xmlmap .= "<lastmod>".date("Y-m-d")."</lastmod>"."\n";
            $xmlmap .= "<changefreq>always</changefreq>"."\n";
            $xmlmap .= "</url>"."\n";
        }
        $xmlmap .="</urlset>"."\n";
        try{
            $fileUrl = 'sitemap.xml';
            $xmlfurl = fopen($fileUrl, "w");
            fwrite($xmlfurl, $xmlmap);
            fclose($xmlfurl);
        }catch (Exception $e){
            return json(["code"=>0,"msg"=>"出错了"]);
        }
        // 生成sitemap.text
        $txtmap = "";
        // 生成首页
        $txtmap .= $host.'/'."\r\n";
        // 生成栏目页
        foreach ($arctype as $item){
            $txtmap .= $host.'/'.$item['url'].'.html'."\r\n";
        }
        // 生成文章页
        foreach ($article as $item){
            $txtmap .= $host.'/'.$item->arctype['url'].'/'.$item['id'].'.html'."\r\n";
        }
        try{
            $fileUrl = 'sitemap.txt';
            $txtfurl = fopen($fileUrl, "w");
            fwrite($txtfurl, $txtmap);
            fclose($txtfurl);
        }catch (Exception $e){
            return json(["code"=>0,"msg"=>"出错了"]);
        }
        // 生成Robots
        $robots = '';
        $robots .='User-agent:*'."\r\n";
        $robots .='Disallow:'."\r\n";
        $robots .='Sitemap:'.$host.'/sitemap.xml'."\r\n";
        // 写入文件
        $fileUrl = 'robots.txt';
        $robotsfurl = fopen($fileUrl, "w");
        fwrite($robotsfurl, $robots);
        fclose($robotsfurl);
        return json(["code"=> 1, "msg"=>"网站地图生成成功"]);
    }
    // 测试外链
    public function check()
    {
        $data = ArticleModel::field('id,title,body')->select()->toArray();
        // 主域名检测
        $url1 = SysconModel::where('field', 'basehost')->value('value');
        $ret1 = [];
        foreach ($data as $key => $item){
            $has = strpos($item['body'], $url1);
            if($has){
                $ret1[$key] = $item;
            }
        }
        $msg1 = '域名：'.$url1.'在文章内容中出现的位置。';
        dump($msg1);
        dump($ret1);
        // 不带www域名检测
        $url2 = str_replace('www.','',$url1);
        $ret2 = [];
        foreach ($data as $key => $item){
            $has = strpos($item['body'], $url2);
            if($has){
                $ret2[$key] = $item;
            }
        }
        $msg2 = '域名：'.$url2.'在文章内容中出现的位置。';
        dump($msg2);
        dump($ret2);
    }
}
