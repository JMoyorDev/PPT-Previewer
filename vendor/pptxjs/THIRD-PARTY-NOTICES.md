# Bundled JavaScript libraries

The viewer dependencies are stored locally so Moodle can load them without
access to a third-party CDN. The following assets are included:

| Assets | Upstream project | License |
| --- | --- | --- |
| `pptxjs.min.js`, `divs2slides.min.js`, `dingbat.js`, `pptxjs.css` | [PPTXjs](https://github.com/meshesha/PPTXjs), commit `1a9260b2062f89ba822aeb54da792236780af8e7` | MIT; see `PPTXjs-LICENSE.txt` |
| `jszip.min.js` | JSZip 2.5.0, bundled by PPTXjs | MIT or GPL-3.0; see `JSZip-LICENSE.markdown` |
| `jszip-utils.min.js` | [JSZipUtils](https://github.com/Stuk/jszip-utils), commit `a01c0fa02c3b32ec44d6743e3b3d4e563c439271` | MIT or GPL-3.0; see `JSZipUtils-LICENSE.markdown` |
| `filereader.js` | FileReader.js v0.99, bundled by PPTXjs | MIT; see `FileReader-LICENSE.txt` |
| `d3.min.js`, `nv.d3.min.js`, `nv.d3.min.css` | D3 and NVD3, bundled by PPTXjs | BSD-3-Clause and Apache-2.0; see `D3-LICENSE.txt` and `NVD3-D3-LICENSE.md` |

JSZip includes code from pako, which is MIT-licensed; its notice is in
`Pako-LICENSE.txt`.
