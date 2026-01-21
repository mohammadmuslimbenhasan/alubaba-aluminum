<?php
declare (strict_types = 1);

namespace app\command;

use app\model\Certificate as CertificateModel;
use think\console\Command;
use think\console\Input;
use think\console\input\Argument;
use think\console\input\Option;
use think\console\Output;
use think\Image;

class Makezs extends Command
{
    protected function configure()
    {
        // 指令配置
        $this->setName('makezs')->setDescription('the makezs command');
    }

    protected function execute(Input $input, Output $output)
    {
        $this->imgs();
    }
    private function imgs(){
        // 指令输出
        // $output->writeln('makezs');
        // $data = CertificateModel::with('category')->where('status', 1)->order('id', 'desc')->limit(1)->select();
        $data = CertificateModel::with('category')->where('status', 1)->order('id', 'asc')->select();
        if ($data->count() == 0) {
            echo '没有可生成的证书!';
        }else{
            $num = 0;
            $rootPath = app()->getRootPath() . 'public';
            // halt($rootPath);
            // 处理图片
            $starttime = time();
            foreach($data as $key => $item){
                // 获取模板图片位置
                $m_dest = $rootPath . $item['category']['litpic'];
                // halt($m_dest);
                // 打开要加水印的图片
                $image = Image::open($m_dest);
                // halt($image);
                // 返回图片的宽度
                $width = $image->width();
                // 返回图片的高度
                $height = $image->height();
                // 返回图片的类型
                $type = $image->type();
                // halt($type);
                // 返回图片的mime类型
                $mime = $image->mime();
                // 返回图片的尺寸数组 0 图片宽度 1 图片高度
                $size = $image->size();
                // 设置保存位置
                $dir = $rootPath.'/cert/'.date('Ym').'/';
                // halt($dir);
                if(!file_exists($dir)){
                    mkdir($dir, 0777);
                }
                $save =  '/cert/'.date('Ym').'/'. date('Ym') . $item['id'] .'.'. $type;
                // halt($save);
                $path = $rootPath. $save;   
                if ($item['number'] != null) {
                    $image1 = $image->text($item['number'], $rootPath. '/static/ttf/Regular.otf', 20, '#c90103', [1322,146])->save($path,$type,100);
                }
                if ($item['name'] != null) {
                    // 姓名坐标转换 汉字高度45，宽度48，距离右侧冒号
                    $namezb = explode(',', $item['category']['namezb']);
                    $len = mb_strlen($item['name']);
                    $nameleft = $namezb[0] - 48 * $len;
                    $nametop = $namezb[1];
                    $image1 = $image->text($item['name'], $rootPath. '/static/ttf/Regular.otf', 36, '#c90103', [$nameleft,$nametop])->save($path,$type,100); 
                }
                if ($item['unit'] != null) {
                    $image1 = $image->text($item['unit'], $rootPath. '/static/ttf/Heavy.otf', 36, '#c90103', Image::ZDY1)->save($path,$type,100);
                }
                if ($item['level'] != null) {
                    $image1 = $image->text($item['level'], $rootPath. '/static/ttf/Heavy.otf', 80, '#c90103', Image::ZDY2)->save($path,$type,100);
                }
                
                // 文件生成后修改数据库
                $newc['litpic'] = $save;
                $newc['status'] = 2;
                $ret = CertificateModel::where('id', $item['id'])->update($newc);
                echo($ret.'-'.$item['id']);
                echo"\n";
                $num++;
            }
            // 计算时间
            $endtime = time();
            $timetotal = $endtime - $starttime;
            $content = '生成'.$num.'个证书！用时： '.$timetotal.' 秒。';
            echo $content;
        }
    }
}
