# depage-mediainfo

**Reads metadata from images, audio and video files and analyzes media urls.**

depage-mediainfo has two jobs: it reads the metadata of files on disk
(MediaInfo), and it parses media urls like youtube or vimeo links into their
parts (UrlAnalyzer).

## Features

- **MediaInfo reads file metadata.** Size, mime type, image dimensions and
  display aspect ratio, IPTC and EXIF headers, and the streams of audio and
  video files.
- **No hard dependencies on system tools.** Image dimensions come from
  `getimagesize()`, only pdf and other formats fall back to ImageMagick's
  `identify`. Audio and video streams are read with `ffprobe`, but a missing
  tool does not break the other information.
- **UrlAnalyzer parses media urls.** It splits a url into its parts and
  recognizes youtube, vimeo and soundcloud links, including their embed urls.
- **Optional caching.** MediaInfo can take a cache for the ffprobe output,
  because reading media files is the slowest part.

## Requirements

- **PHP >= 8.3**
- optional: `ffprobe` to read audio and video streams
- optional: `identify` (ImageMagick) to read the size of pdf and eps files

## Installation

```sh
composer require depage/mediainfo
```

## Usage

Read the information of a file:

```php
use Depage\MediaInfo\MediaInfo;

$mediainfo = new MediaInfo();
$info = $mediainfo->getInfo("/path/to/file.jpg");

echo $info['name'];             // "file.jpg"
echo $info['width'];            // image width in pixels
echo $info['displayAspectRatio'];
echo $info['mime'];             // "image/jpeg"

if ($info['isImage']) {
    // ...
}
```

The options of MediaInfo can be passed to the constructor. They name the
external tools and hold an optional cache:

```php
$mediainfo = new MediaInfo([
    'cache' => $cache,          // any object with age(), get(), set() and clear()
    'ffprobe' => "/usr/local/bin/ffprobe",
    'identify' => "identify",
]);
```

Note that the options are lowercased, so use lowercase keys.

Analyze a media url:

```php
use Depage\MediaInfo\UrlAnalyzer;

$analyzer = new UrlAnalyzer();
$info = $analyzer->analyze("https://www.youtube.com/watch?v=dQw4w9WgXcQ");

echo $info->platform;           // "youtube"
echo $info->videoId;            // "dQw4w9WgXcQ"
echo $info->getEmbedUrl();      // "https://www.youtube-nocookie.com/embed/dQw4w9WgXcQ"

echo $info->toXml()->saveXML(); // the url information as xml
```

UrlAnalyzer returns a `UrlInfo` object, or one of its subclasses `Youtube`,
`Vimeo` and `Soundcloud`, which add the platform specific fields.

## Development

```sh
make test       # run the PHPUnit test suite
make cs         # check the code style
make compat     # check the PHP version compatibility
make doc        # generate the API documentation
```

## License (dual)

- GPL-2.0: <https://www.gnu.org/licenses/gpl-2.0.html>
- MIT: <https://opensource.org/licenses/MIT>
