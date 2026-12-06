<?php

namespace Depage\MediaInfo\Tests;

use PHPUnit\Framework\TestCase;
use Depage\MediaInfo\UrlInfo;
use Depage\MediaInfo\UrlAnalyzer;
use Depage\MediaInfo\UrlInfo\Soundcloud;
use Depage\MediaInfo\UrlInfo\Youtube;
use Depage\MediaInfo\UrlInfo\Vimeo;

/**
 * Tests for the url analyzer and the url info classes.
 **/
class UrlAnalyzerTest extends TestCase
{
    // {{{ testAnalyzeGenericUrl()
    public function testAnalyzeGenericUrl()
    {
        $analyzer = new UrlAnalyzer();
        $info = $analyzer->analyze("https://example.com/path/to/file.jpg");

        $this->assertInstanceOf(UrlInfo::class, $info);
        $this->assertSame("https://example.com/path/to/file.jpg", $info->url);
        $this->assertTrue($info->valid);
        $this->assertSame("https", $info->scheme);
        $this->assertSame("example.com", $info->host);
        $this->assertSame("/path/to/file.jpg", $info->path);
        $this->assertSame("https://example.com/path/to/file.jpg", $info->getEmbedUrl());
    }
    // }}}
    // {{{ testAnalyzeInvalidUrl()
    public function testAnalyzeInvalidUrl()
    {
        $analyzer = new UrlAnalyzer();
        $info = $analyzer->analyze("not a url");

        $this->assertFalse($info->valid);
        $this->assertNull($info->host);
    }
    // }}}

    // {{{ testFactoryYoutube()
    public function testFactoryYoutube()
    {
        $info = UrlInfo::factory("https://www.youtube.com/watch?v=dQw4w9WgXcQ");

        $this->assertInstanceOf(Youtube::class, $info);
        $this->assertSame("youtube", $info->platform);
        $this->assertSame("dQw4w9WgXcQ", $info->videoId);
        $this->assertTrue($info->isVideo);
    }
    // }}}
    // {{{ testFactoryYoutubeShortLink()
    public function testFactoryYoutubeShortLink()
    {
        $info = UrlInfo::factory("https://youtu.be/dQw4w9WgXcQ");

        $this->assertInstanceOf(Youtube::class, $info);
        $this->assertSame("dQw4w9WgXcQ", $info->videoId);
    }
    // }}}
    // {{{ testFactoryYoutubeShortsLink()
    public function testFactoryYoutubeShortsLink()
    {
        $info = UrlInfo::factory("https://www.youtube.com/shorts/dQw4w9WgXcQ");

        $this->assertInstanceOf(Youtube::class, $info);
        $this->assertSame("dQw4w9WgXcQ", $info->videoId);
    }
    // }}}
    // {{{ testFactoryVimeo()
    public function testFactoryVimeo()
    {
        $info = UrlInfo::factory("https://vimeo.com/123456789");

        $this->assertInstanceOf(Vimeo::class, $info);
        $this->assertSame("vimeo", $info->platform);
        $this->assertSame("123456789", $info->videoId);
        $this->assertTrue($info->isVideo);
    }
    // }}}
    // {{{ testFactorySoundcloud()
    public function testFactorySoundcloud()
    {
        $info = UrlInfo::factory("https://soundcloud.com/user/track");

        $this->assertInstanceOf(Soundcloud::class, $info);
        $this->assertSame("soundcloud", $info->platform);
        $this->assertTrue($info->isAudio);
    }
    // }}}
    // {{{ testFactoryGeneric()
    public function testFactoryGeneric()
    {
        $info = UrlInfo::factory("https://example.com/page");

        $this->assertSame(UrlInfo::class, get_class($info));
    }
    // }}}

    // {{{ testYoutubeEmbedUrl()
    public function testYoutubeEmbedUrl()
    {
        $info = UrlInfo::factory("https://www.youtube.com/watch?v=dQw4w9WgXcQ");

        $this->assertSame("https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ", $info->getEmbedUrl());
    }
    // }}}
    // {{{ testVimeoEmbedUrl()
    public function testVimeoEmbedUrl()
    {
        $info = UrlInfo::factory("https://vimeo.com/123456789");

        $this->assertSame("https://player.vimeo.com/video/123456789", $info->getEmbedUrl());
    }
    // }}}
    // {{{ testSoundcloudEmbedUrl()
    public function testSoundcloudEmbedUrl()
    {
        $info = UrlInfo::factory("https://soundcloud.com/user/track");

        $this->assertSame(
            "https://w.soundcloud.com/player/?url=" . rawurlencode("https://soundcloud.com/user/track"),
            $info->getEmbedUrl()
        );
    }
    // }}}

    // {{{ testToXmlContainsFields()
    public function testToXmlContainsFields()
    {
        $info = UrlInfo::factory("https://example.com/page");

        $doc = $info->toXml();
        $root = $doc->documentElement;

        $this->assertSame("url", $root->nodeName);
        $this->assertSame("https://example.com/page", $root->getAttribute("url"));
        $this->assertSame("1", $root->getAttribute("valid"));
        $this->assertSame("example.com", $root->getAttribute("host"));
        $this->assertSame("https://example.com/page", $root->getAttribute("embedUrl"));
    }
    // }}}
    // {{{ testToXmlAddsPlatformFields()
    public function testToXmlAddsPlatformFields()
    {
        $info = UrlInfo::factory("https://www.youtube.com/watch?v=dQw4w9WgXcQ");

        $root = $info->toXml()->documentElement;

        $this->assertSame("dQw4w9WgXcQ", $root->getAttribute("videoId"));
    }
    // }}}
}
