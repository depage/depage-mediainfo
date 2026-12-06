<?php

namespace Depage\MediaInfo\Tests;

use PHPUnit\Framework\TestCase;
use Depage\MediaInfo\MediaInfo;

/**
 * Tests for the mediainfo class.
 **/
class MediaInfoTest extends TestCase
{
    protected string $image;

    // {{{ setUp()
    protected function setUp(): void
    {
        // create a small 8x4 png in the temp folder for the image tests
        $this->image = tempnam(sys_get_temp_dir(), "dpmediainfo") . ".png";
        $im = imagecreatetruecolor(8, 4);
        imagepng($im, $this->image);
    }
    // }}}
    // {{{ tearDown()
    protected function tearDown(): void
    {
        if (file_exists($this->image)) {
            unlink($this->image);
        }
    }
    // }}}

    // {{{ testGetInfoImage()
    public function testGetInfoImage()
    {
        $mediainfo = new MediaInfo();
        $info = $mediainfo->getInfo($this->image);

        $this->assertTrue($info['exists']);
        $this->assertTrue($info['isImage']);
        $this->assertFalse($info['isVideo']);
        $this->assertFalse($info['isAudio']);
        $this->assertSame(8, $info['width']);
        $this->assertSame(4, $info['height']);
        $this->assertEqualsWithDelta(2.0, $info['displayAspectRatio'], 0.001);
        $this->assertSame("image/png", $info['mime']);
    }
    // }}}
    // {{{ testGetInfoMissingFile()
    public function testGetInfoMissingFile()
    {
        $mediainfo = new MediaInfo();
        $info = $mediainfo->getInfo("/does/not/exist.jpg");

        $this->assertFalse($info['exists']);
    }
    // }}}
    // {{{ testIsImageAfterGetInfo()
    public function testIsImageAfterGetInfo()
    {
        $mediainfo = new MediaInfo();
        $mediainfo->getInfo($this->image);

        $this->assertTrue($mediainfo->isImage());
        $this->assertFalse($mediainfo->isVideo());
        $this->assertFalse($mediainfo->isAudio());
    }
    // }}}
    // {{{ testGetBasicInfo()
    public function testGetBasicInfo()
    {
        $mediainfo = new MediaInfo();
        $info = $mediainfo->getBasicInfo($this->image);

        $this->assertTrue($info['exists']);
        $this->assertSame(basename($this->image), $info['basename']);
        $this->assertSame("png", $info['extension']);
        $this->assertGreaterThan(0, $info['filesize']);
    }
    // }}}

    // {{{ testNonEmptyReturnsFirstValue()
    public function testNonEmptyReturnsFirstValue()
    {
        $this->assertSame("b", MediaInfo::nonEmpty("", null, "b", "c"));
        $this->assertSame("", MediaInfo::nonEmpty("", null));
    }
    // }}}
}
