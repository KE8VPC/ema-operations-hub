<?php
declare(strict_types=1);
namespace App\Updates;

final class GitHubReleases
{
    private static function prefix(string $repository):string
    {
        if(!preg_match('#^[a-z0-9][a-z0-9-]{0,38}/[a-z0-9_][a-z0-9_.-]{0,99}$#iD',$repository))throw new \RuntimeException('Configure the GitHub release repository as owner/name.');
        return 'https://github.com/'.$repository.'/releases/download/';
    }

    public static function feed(string $repository,string $channel,?int $base=null):string
    {
        if(!in_array($channel,['stable','preview'],true))throw new \RuntimeException('Choose the stable or preview GitHub release channel.');
        return self::prefix($repository).$channel.'/'.($base===null?'latest.json':'from-'.$base.'.json');
    }

    public static function requireAsset(string $url,string $repository):void
    {
        $prefix=self::prefix($repository);
        if(!str_starts_with($url,$prefix)||!preg_match('#^[a-z0-9][a-z0-9._-]{0,99}/[a-z0-9][a-z0-9._-]{0,159}\.(?:zip|json)$#iD',substr($url,strlen($prefix))))throw new \RuntimeException('Use a release asset from the configured GitHub repository.');
        Trust::url($url);
    }

    public static function redirectHost(string $url):string
    {
        $parts=parse_url($url);
        if(!$parts||($parts['scheme']??'')!=='https'||($parts['host']??'')!=='release-assets.githubusercontent.com'
            ||isset($parts['user'])||isset($parts['pass'])||isset($parts['fragment'])||($parts['port']??443)!==443
            ||strlen($url)>8192||preg_match('/[\x00-\x20\x7f\\\\]/',$url)
            ||!preg_match('#^/github-production-release-asset(?:-[a-f0-9]+)?/[a-zA-Z0-9/_-]+$#D',$parts['path']??'')){
            throw new \RuntimeException('GitHub redirected outside its release asset service.');
        }
        return $parts['host'];
    }
}
