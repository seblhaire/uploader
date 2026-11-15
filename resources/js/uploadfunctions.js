import $ from 'jquery';
/*Processor to display upload results*/
var UploadedFileContainer = {
    processor: null,
    idx: null,
    init: function (processor) {
        this.processor = processor;
        this.idx = this.processor.uploader.fileidx;
    },
    build: function (file, info) {
        var link = $('<a></a>')
                .attr('href', this.buildurl(file, info))
                .attr('target', '_blank')
                .html(file.filename);
        return this.builddiv(this.idx)
                .html('#' + file.file_id + '&nbsp;')
                .append(link);
    },
    builddiv: function (idx) {
        return $('<div></div>')
                .attr('id', this.processor.uploader.filedivid + '_file_' + idx)
                .addClass(this.processor.uploader.options.filecontainerclass);
    },
    buildurl: function (file, info) {
        if (file.url != undefined) {
            return file.url;
        } else {
            if (info != undefined && info.baseurl != undefined && info.baseurl != null) {
                return info.baseurl + file.filename;
            } else if (this.processor.baseurl != undefined && this.processor.baseurl != null) {
                return this.processor.baseurl + file.filename;
            } else if (this.processor.uploader.options.resultbaseurl != undefined && this.processor.uploader.options.resultbaseurl != null) {
                return this.processor.uploader.options.resultbaseurl + file.filename;
            }
        }
    }
}

var UploadresultProcessor = {
    uploader: null, //uploader object
    filelist: null,
    init: function (uploader) {
        this.uploader = uploader;
        this.filelist = [];
    },
    countFiles: function () {
        return this.filelist.length;
    },
    removefile: function (pos) {
        this.filelist.splice(pos, 1);
    },
    process: function (res) { //  process result of file uploader
        if (res.ok) {
            let self = this;
            $.each(res.files, function (i, file) { //processes each uploaded file
                var filecontainer = Object.create(self.uploader.options.filecontainer);
                filecontainer.init(self);
                var info = null;
                if (res.info != undefined) {
                    info = res.info;
                }
                self.filelist[self.uploader.fileidx] = file;
                $('#' + self.uploader.filedivid).append(filecontainer.build(file, info));
                self.uploader.fileidx++;
            });
            if (!self.uploader.options.multiple) {
                self.uploader.hideuploader();
            }
        } else {
            this.uploader.notify(
                    this.uploader.options.alerterrorclass,
                    res.message
                    );
        }
    },
    buildresdiv: function (id, myclass) {
        return $('<div></div>')
                .attr('id', id)
                .addClass(myclass);
    }
}

var UploadedFileContainer2 = {
    build: function (file, info) {
        var url = this.buildurl(file, info);
        var thumbnail = this.dothumbnail(file.ext, url);
        var content = this.docontent(file, this.idx, url);
        return this.builddiv(this.idx)
                .append(thumbnail)
                .append(content);
    },
    dothumbnail: function (ext, url) {
        // builds a thumbnail with Fontawesome icons or a file
        var image = false;
        var img = null;
        switch (ext) {
            case 'png':
            case 'jpg':
            case 'jpeg':
            case 'gif':
                img = $('<img></img>').addClass('uploadimg').attr('src', url);
                image = true;
                break;
            case 'pdf':
                img = $('<i></i>').addClass('fas fa-file-pdf fa-5x');
                break;
            case 'doc':
            case 'rtf':
            case 'docx':
            case 'doc':
            case 'odt':
                img = $('<i></i>').addClass('fas fa-file-word fa-5x');
                break;
            case 'txt':
                img = $('<i></i>').addClass('far fa-file-alt fa-5x');
                break;
            case 'html':
            case 'htm':
            case 'xml':
                img = $('<i></i>').addClass('fas fa-file-code fa-5x');
                break;
            case 'ogg':
            case 'mp3':
            case 'aac':
            case 'raw':
            case 'flac':
            case 'au':
                img = $('<i></i>').addClass('fas fa-file-audio fa-5x');
                break;
            case 'zip':
            case 'gz':
                img = $('<i></i>').addClass('far fa-file-archive fa-5x');
                break;
            case 'xls':
            case 'ods':
            case 'csv':
                img = $('<i></i>').addClass('fas fa-file-excel fa-5x');
                break;
            case 'ppt':
            case 'odp':
                img = $('<i></i>').addClass('far fa-file-powerpoint fa-5x');
                break;
            case 'avi':
            case 'mov':
            case 'mpg':
            case 'mpeg':
            case 'mpa':
            case 'asf':
            case 'wma':
            case 'mp2':
                img = $('<i></i>').addClass('far fa-file-video fa-5x');
                break;
            default:
                img = $('<i></i>').addClass('far fa-file fa-5x');
        }
        if (image) {
            return $('<div></div>')
                    .addClass('flex-shrink-0 uploadicon')
                    .append(
                        $('<a></a>')
                            .attr('href', url)
                            .attr('target', '_blank')
                            .attr('data-bs-toggle', "tooltip")
                            .attr('data-bs-html', "true")
                            .attr('data-bs-title', "<img class=\"tooltip-img\" src=\"" + url + "\"/>")
                            .append(img)
                    );
        } else {
            return $('<div></div>')
                    .addClass('flex-shrink-0 uploadicon')
                    .append(
                            $('<a></a>').attr('href', url).attr('target', '_blank').append(img)
                            );
        }
    },
    docontent: function (fileobj, i, url) { //prepares data to diplay in result div
        var id = this.processor.uploader.divid;
        if (fileobj.file_id != undefined) {
            id += '_' + fileobj.file_id;
        } else {
            id += '_' + i;
        }
        // copy button
        var cpbtn = $('<i></i>')
                .attr('title', 'Copy')
                .addClass('far fa-copy uploaderresultbtn copybtn')
                .attr('id', id + '_copy')
                .on('click', {url: url}, function(e){
                    if (navigator.clipboard != undefined){
                        navigator.clipboard.writeText(url);
                    }
                });
        //delete button
        var delbtn = $('<i></i>')
                .attr('title', 'Delete')
                .addClass('far fa-trash-alt uploaderresultbtn')
                .attr('id', id + '_del')
                .on('click', {uploader: this.processor.uploader, filecont: this}, function (e) {
                    if (confirm(e.data.uploader.options.delmessage)) {
                        $.ajax({
                            url: e.data.uploader.options.delurl,
                            type: 'POST',
                            data: {
                                id: fileobj.file_id
                            },
                            dataType: 'json',
                            headers: {
                                'X-CSRF-Token': e.data.uploader.options.csrf
                            },
                        })
                        .done(function (result) { //send upload results to result processor
                            $('#' + id + '_del').parents('div.uploadres').remove();
                            e.data.filecont.processor.removefile(e.data.filecont.idx);
                            if (!e.data.uploader.options.multiple) {
                                e.data.uploader.showall();
                            }
                        });
                    }
                });
        var p = $('<p></p>');
        if (fileobj.file_id != undefined) {
            var returnid = fileobj.file_id;
            p.html('#id: ' + fileobj.file_id);
        } else {
            var returnid = i;
        }
        p.append(cpbtn)
                .append(delbtn)
        var input = $('<input/>').attr('type', 'hidden').attr('name', this.processor.uploader.divid + "[" + i + "]").val(returnid);
        return $('<div></div>')
                .append($('<h5></h5>').addClass('mt-0 mb-1').html(fileobj.filename))
                .append(input)
                .append(p);
    }
}
// extend base result object
var UploadedFileContainerExt = $.extend({}, UploadedFileContainer, UploadedFileContainer2);


window.UploadedFileContainerExt = UploadedFileContainerExt;
window.UploadedFileContainer = UploadedFileContainer;
window.UploadresultProcessor = UploadresultProcessor;