<?php
namespace app\admin\controller;

use app\model\Certificate as CertificateModel;
use app\model\Category as CategoryModel;
use app\validate\CertificateValidate;
use app\BaseController;
use think\facade\View;
use think\Request;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use PhpOffice\PhpSpreadsheet\Reader\Xls;
// use think\facade\Filesystem;
use think\facade\Db;
use think\Image;

class Certificate extends Base
{
    /**
     * 显示资源列表
     *
     * @return \think\Response
     */
    public function index(Request $request)
    {
        // 获取分类
        $category = CategoryModel::order('id', 'desc')->select();
        View::assign('category', $category);
        // 获取未生成的数量
        $status1num = CertificateModel::where('status', 1)->count();
        View::assign('status1num', $status1num);
        $keys = ['status' => '', 'category_id' => '', 'time' => '', 'keywords' => ''];
        View::assign('keys', $keys);
        $keys = $request->get();
        if ($keys != null) {
            $where = [];
            // 状态检测
            if (isset($keys['status']) and $keys['status'] != null) {
                $where[] = ['status', '=', $keys['status']];
            }else{
                $keys['status'] = '';
            }
            // 分类检测
            if (isset($keys['category_id']) and $keys['category_id'] != null) {
                $where[] = ['category_id', '=', $keys['category_id']];
            }else{
                $keys['category_id'] = '';
            }
            // 时间段检测
            if (isset($keys['time'])) {
                if ($keys['time'] != null) {
                    $time1 = substr($keys['time'],0,10);
                    $time2 = substr($keys['time'],-10,10);
                    $time2 = date("Y-m-d", strtotime($time2) + 86400);
                }else{
                    $time1 = "2020-01-01";
                    $time2 = date("Y-m-d",strtotime("+1 day"));
                    $keys['time'] = '';
                }
            }else{
                $time1 = "2020-01-01";
                $time2 = date("Y-m-d",strtotime("+1 day"));
                $keys['time'] = '';
            }
            // 关键词检测
            if (isset($keys['keywords']) and $keys['keywords'] != null) {
                $where[] = ['title|desc', 'like', '%' . $keys['keywords'] . '%'];
            }else{
                $keys['keywords'] = '';
            }
            View::assign('keys', $keys);
            // 数据查询
            $data = CertificateModel::where($where)->whereBetweenTime('create_time', $time1,$time2)->order('id', 'desc')->paginate(['list_rows' => 10, 'query' => $keys]);
            View::assign('data', $data);
            return View::fetch();
        }
        $data = CertificateModel::order('id', 'desc')->paginate(13);
        View::assign('data', $data);
        return View::fetch();
    }
    /**
     * 显示创建资源表单页.
     *
     * @return \think\Response
     */
    public function create()
    {
        // 获取分类
        $category = CategoryModel::order('id', 'desc')->select();
        View::assign('category', $category);
        return View::fetch();
    }
    /**
     * 保存新建的资源
     *
     * @param  \think\Request  $request
     * @return \think\Response
     */
    public function save(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $validate = new CertificateValidate;
            if (!$validate->scene('save')->check($input)) {
                return $this->error($validate->getError());
            }
            // 入库
            $ret = CertificateModel::create($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '添加成功', 'url' => '/' . config('app.path') . '/certificate']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    /**
     * 显示指定的资源
     *
     * @param  int  $id
     * @return \think\Response
     */
    public function read($id)
    {
        //
    }
    /**
     * 显示编辑资源表单页.
     *
     * @param  int  $id
     * @return \think\Response
     */
    public function edit(int $id)
    {
        // 获取分类
        $category = CategoryModel::order('id', 'desc')->select();
        View::assign('category', $category);
        // 根据id查询
        $data = CertificateModel::find($id);
        View::assign('data', $data);
        return View::fetch();
    }
    /**
     * 保存更新的资源
     *
     * @param  \think\Request  $request
     * @param  int  $id
     * @return \think\Response
     */
    public function update(Request $request, int $id)
    {
        if (request()->isAjax()) {
            $input = $request->put();
            $validate = new CertificateValidate;
            if (!$validate->scene('update')->check($input)) {
                return $this->error($validate->getError());
            }
            $ret = CertificateModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功', 'url' => '/' . config('app.path') . '/certificate']);
            } else {
                return json(['code' => 0, 'msg' => '请修改内容后再提交']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    /**
     * 删除指定资源
     *
     * @param  int  $id
     * @return \think\Response
     */
    public function delete(int $id)
    {
        if (request()->isAjax()) {
            $ret = CertificateModel::destroy($id);
            if ($ret) {
                return json(['code' => 1, 'msg' => '删除成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // ajax+layui修改状态
    public function status(Request $request)
    {
        if (request()->isAjax()) {
            $input = $request->post();
            $id = $input['id'];
            // 入库
            $ret = CertificateModel::where('id', $id)->update($input);
            if ($ret) {
                return json(['code' => 1, 'msg' => '修改成功']);
            } else {
                return json(['code' => 0, 'msg' => '操作失败！']);
            }
        } else {
            return $this->error('非法请求！！');
        }
    }
    // 文件导入
    public function import(Request $request)
    {
        header("Content-type:text/html;charset=utf-8");
        $input = $request->post();
        // halt($input);
        // 表单验证
        $validate = new CertificateValidate;
        if (!$validate->scene('import')->check($input)) {
            return $this->error($validate->getError());
        }
        // 定义文件路径
        $filePath = $_SERVER['DOCUMENT_ROOT'] . $input['file'];
        // halt($filePath);
        //获取文件后缀
        $ext = pathinfo($filePath, PATHINFO_EXTENSION);
        if  ($ext === 'xls') {
            $reader = new Xls();
        } else {
            $reader = new Xlsx();
        }
        // 获取表结构
        $sql = "show full columns from tp_certificate";
        $list = Db::query($sql);
        // 设置获取类型comment注释；field字段名
        $type = 'comment';
        // 将表结构按照备注为id组成新的数组
        $fieldArr = [];
        foreach($list as $key => $item){
            if ($type == 'comment') {
                $fieldArr[$item['Comment']] = $item['Field'];
            }else{
                $fieldArr[$item['Field']] = $item['Field'];
            }

        }
        // 加载文件
        $PHPExcel = $reader->load($filePath);
        if (!$PHPExcel = $reader->load($filePath)) {
            return json(['code' => 0, 'msg' => '文件打开失败！']);
        }
        $currentSheet = $PHPExcel->getSheet(0);  //读取文件中的第一个工作表
        $allColumn = $currentSheet->getHighestDataColumn(); //取得最大的列号
        $allRow = $currentSheet->getHighestRow(); //取得一共有多少行
        $maxColumnNumber = Coordinate::columnIndexFromString($allColumn);
        // 获取文件每列标题
        $fields = [];
        for ($currentRow = 1; $currentRow <= 1; $currentRow++) {
            for ($currentColumn = 1; $currentColumn <= $maxColumnNumber; $currentColumn++) {
                $val = $currentSheet->getCellByColumnAndRow($currentColumn, $currentRow)->getValue();
                $fields[] = $val;
            }
        }
        // 根据已有标题组合数据
        $insert = [];
        for ($currentRow = 2; $currentRow <= $allRow; $currentRow++) {
            $values = [];
            for ($currentColumn = 1; $currentColumn <= $maxColumnNumber; $currentColumn++) {
                $val = $currentSheet->getCellByColumnAndRow($currentColumn, $currentRow)->getValue();
                $values[] = is_null($val) ? '' : $val;
            }
            $row = [];
            $temp = array_combine($fields, $values);
            foreach ($temp as $k => $v) {
                if (isset($fieldArr[$k]) && $k !== '') {
                    $row[$fieldArr[$k]] = $v;
                }
            }
            if ($row) {
                $insert[] = $row;
            }
        }
        // 空数据检测
        $totalnum = count($insert);
        if ($totalnum == 0){
            return json(['code' => 0, 'msg' => '文件无数据！']);
        }
        // 添加证书模板id
        foreach($insert as $key => $item){
            $insert[$key]['category_id'] = $input['category_id'];
        }
        // 重复数据检测
        $failnum = 0;
        $failarr = [];
        foreach($insert as $key => $item){
            $has = CertificateModel::where($item)->find();
            if ($has) {
                $failnum++;
                $failarr[] = $item;
                unset($insert[$key]);
            }
        }
        // 添加写入管理员和时间
        foreach($insert as $key => $item){
            $insert[$key]['admin_id'] = session('admin.id');
            $insert[$key]['create_time'] = time();
        }
        // 将数据写入文件-当有重复文件时写入
        $failtext = '';
        if ($failnum > 0) {
            $text = "";
            foreach($failarr as $key => $item){
                foreach($fields as $k => $v){
                   $text .= $v .':'. $item[$fieldArr[$v]] . '；';
                }
                $text .= "\r\n";
            }
            // 设置txt文件编码
            $text = mb_convert_encoding($text, 'UTF-8', 'auto');
            $texturl = '/txt/'. date('Y-m-d-H-i-s') .'.txt'; // txt文件保存路径
            $fileUrl = $_SERVER['DOCUMENT_ROOT'] . $texturl;
            $txtfurl = fopen($fileUrl, "w");
            fwrite($txtfurl, $text);
            fclose($txtfurl);
            $failtext = '<a style="color:red" href="' . $texturl . '" target="_blank">[点击下载导入失败文件]</a>';
        }
        // 批量写入数据
        $ret = CertificateModel::insertAll($insert);
        // 数据返回
        $msg = '共计 '. $totalnum .' 条，导入成功 ' . $ret . ' 条，失败 '. $failnum .' 条。';
        $content = '<div>' . $msg . '</div>' . $failtext;
        return json(['code' => 1, 'msg' => '导入完成', 'content' => $content]);
    }
    // 证书批量生成
    public function createall()
    {
        $data = CertificateModel::with('category')->where('status', 1)->order('id', 'desc')->limit(100)->select();
        if ($data->count() == 0) {
            return json(['code' => 0, 'msg' => '没有可生成的证书!']);
        }
        $num = 0;
        // 处理图片
        $starttime = time();
        foreach($data as $key => $item){
            makeimg($item);
            $num++;
        }
        // 计算时间
        $endtime = time();
        $timetotal = $endtime - $starttime;
        $content = '生成'.$num.'个证书！用时： '.$timetotal.' 秒。';
        return json(['code' => 1, 'msg' => '生成成功', 'content' => $content]);
    }
    // 生成单个证书
    public function createimg($id)
    {
        $data = CertificateModel::find($id);
        if (!$data) {
            return json(['code' => 0, 'msg' => '没有可生成的证书!']);
        }
        $num = 0;
        // 处理图片
        $starttime = time();
        makeimg($data);
        $num++;
        // 计算时间
        $endtime = time();
        $timetotal = $endtime - $starttime;
        $content = '生成'.$num.'个证书！用时： '.$timetotal.' 秒。';
        return json(['code' => 1, 'msg' => '生成成功', 'content' => $content]);

    }

}
