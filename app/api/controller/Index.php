<?php
namespace app\api\controller;

use app\model\Region as RegionModel;
use app\model\Syscon as SysconModel;
use app\model\Banner as BannerModel;
use app\model\Pic as PicModel;
use think\facade\Cookie;
use app\BaseController;
use think\facade\View;
use think\Request;


class Index extends Base
{
    public function index()
    {
    	return $this->api('index', 'api首页');
    }

    // 带分页数据获取
    public function getmeijia($meijiatype_id = null, $page = 1, $list_rows = 10)
    {
        $where[] = ['status', '=', 1];
        if ($meijiatype_id != null) {
            $where[] = ['meijiatype_id', '=', $meijiatype_id];
        }
        $data = MeijiaModel::with('meijiatype')->where($where)->order('create_time', 'desc')->paginate(['list_rows' => $list_rows, 'page' => $page]);
        return $this->api($data, '美甲获取成功');
    }
    // 获取系统设置
    public function getsyscon()
    {
        $data = SysconModel::select()->column('value', 'field');
        return $this->api($data, '系统设置获取成功');
    }
    // 获取电脑站banner
    public function getbanner()
    {
        $data = BannerModel::where('bannertype_id', 1)->where('status', 1)->order('sort', 'asc')->select();
        return $this->api($data, '电脑站banner获取成功');
    }
    // 获取电脑站banner
    public function getbannerm()
    {
        $data = BannerModel::where('bannertype_id', 2)->where('status', 1)->order('sort', 'asc')->select();
        return $this->api($data, '手机站banner获取成功');
    }
    // 获取常用图片
    public function getpic()
    {
        $data = PicModel::column('litpic', 'field');
        return $this->api($data, '常用图片获取成功');
    }
    // 单张图片上传
    public function uploadimage(Request $request)
    {
        // 获取表单上传文件 例如上传了001.jpg
        $file = request()->file('image');
        // 上传图片到本地服务器-系统主目录upload自定义目录pic
        $savename = \think\facade\Filesystem::disk('public')->putFile( 'image', $file);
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
        return $this->api($savename, '图片上传成功');
    }
    // 获取省
    public function getcity($id = 0)
    {
        if (request()->isAjax()) {
            if ($id == 0) {
                $data = RegionModel::where('level', 1)->select();
            }else{
                $data = RegionModel::where('parent_id', $id)->select();
            }
            return $this->api($data, '城市获取成功');
        } else {
            return $this->error('非法请求！！');
        }
    }
    // 测试token
    public function token(Request $request)
    {
        // halt($request);
        $user = $request->user_id;
        return $this->api($user, 'token获取成功！');
    }
}
