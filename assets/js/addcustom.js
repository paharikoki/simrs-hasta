/* by irfani@gmail.com */
/* (function (window, document, $) {
    "use strict"; */
    var $html = $("html");
    var $body = $("body");
    var urlroot = location.protocol + '//' + location.host + '/2024/rshasta/';
    var urlobj;

    function updateJakartaTime() {
   let currentDate = new Date();

    // Convert the date to Jakarta time
    let options = {
      timeZone: 'Asia/Jakarta',
      hour12: false, // Use 24-hour format
      //weekday: 'long', // Display the full weekday name
      //year: 'numeric', // Display the full year
      //month: '2-digit', // Display the full month name
      //day: '2-digit', // Display the day of the month
      hour: '2-digit', // Display hours in 2-digit format
      minute: '2-digit', // Display minutes in 2-digit format
      second: '2-digit' // Display seconds in 2-digit format
    };
    
    // Get the date and time in Jakarta time
    var jakartaTime = currentDate.toLocaleString('en-US', options);
    var [jam, menit, detik] = jakartaTime.split(":");
    $("#jam").text(jam + ":" + menit + ":" + detik);
    
    //console.log("Jakarta Time: " + jam + ":" + menit + ":" + detik);
    //console.log("CPU Time: " + currentDate);
}
//alert("The Server time is " + sd.toLocaleString());
setInterval(updateJakartaTime, 1000);
   
    $('.select2, .select2-size-sm').select2();

    $('.select2bs4, .select2bs4-size-sm').select2({
      theme: 'bootstrap4'
    })

     function BrowseServer(obj)
     {
          urlobj = obj;
          OpenServerBrowser(
          urlroot+'filemanager/filemanager/index.php',
          screen.width * 0.7,
          screen.height * 0.7 ) ;
     }

     function OpenServerBrowser( url, width, height )
     {
          var iLeft = (screen.width - width) / 2 ;
          var iTop = (screen.height - height) / 2 ;
          var sOptions = "toolbar=no,status=no,resizable=yes,dependent=yes" ;
          sOptions += ",width=" + width ;
          sOptions += ",height=" + height ;
          sOptions += ",left=" + iLeft ;
          sOptions += ",top=" + iTop ;
          var oWindow = window.open( url, "BrowseWindow", sOptions ) ;
     }

     function SetUrl( url, width, height, alt )
     {
          document.getElementById(urlobj).value = url ;
          oWindow = null;
     }

     $('button#browse_image').on('click',function(){
        BrowseServer('txtlogo');
     })


    function open_modal(title,open_url,img_loading) {
        $(".modal-title").html(title);
        $(".modal-body").html(img_loading);
        $(".modal-body").load(open_url);
        $('#myModal').modal('show');
    }

    function getNum(val) {
        if (isNaN(val)) {
        return 0;
        }
        return val;
    }

    function popUp(URL) {
        day = new Date();
        id = day.getDate();
        eval("page" + id + " = window.open(URL, '" + id + "', 'toolbar=0,scrollbars=1,location=0,statusbar=0,menubar=0,resizable=1,width=1000,height=500,left=50,top=50');");
    }

    function getParent(par1,par2){
        $("input#txtparent").val(par2);
        $("input#txtParentID").val(par1);
    }

    function formatRupiah(angka, prefix){
        var number_string = angka.replace(/[^,\d]/g, '').toString(),
        split   		= number_string.split(','),
        sisa     		= split[0].length % 3,
        rupiah     		= split[0].substr(0, sisa),
        ribuan     		= split[0].substr(sisa).match(/\d{3}/gi);

        // tambahkan titik jika yang di input sudah menjadi angka ribuan
        if(ribuan){
            separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }

        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return prefix == undefined ? rupiah : (rupiah ? 'Rp. ' + rupiah : '');
    }


    // Tooltip Initialization
    $('[data-toggle="tooltip"]').tooltip({
        container: "body",
    });

    $("span.select2-container").tooltip({
        title: function() {
        return $(this).prev().attr("title");
        },
        placement: "top",
    });

    function add_qstring(querystring) {
        /*var querystring = qstring; */
        $('#menu_emr_nav a[id^=menu]').each(function(){
            var href = $(this).attr('href');
            href += (href.match(/\?/) ? '&' : '?') + querystring;
            return $(this).attr('href', href);
        });
    }

    var dat = new Date();
    var curday = dat.getDate();
    var curmon = dat.getMonth()+1;
    var curyear = dat.getFullYear();

    function checkleapyear(datea)
    {
        if(datea.getYear()%4 == 0)
        {
            if(datea.getYear()% 10 != 0)
            {
                return true;
            }
            else
            {
                if(datea.getYear()% 400 == 0)
                    return true;
                else
                    return false;
            }
        }
    return false;
    }
    function DaysInMonth(Y, M) {
        with (new Date(Y, M, 1, 12)) {
            setDate(0);
            return getDate();
        }
    }
    function datediff(date1, date2) {
        var y1 = date1.getFullYear(), m1 = date1.getMonth(), d1 = date1.getDate(),
        y2 = date2.getFullYear(), m2 = date2.getMonth(), d2 = date2.getDate();

        if (d1 < d2) {
            m1--;
            d1 += DaysInMonth(y2, m2);
        }
        if (m1 < m2) {
            y1--;
            m1 += 12;
        }
        return [y1 - y2, m1 - m2, d1 - d2];
    }
    function calage(ctgl, objID)
    {
        
    var calday = ctgl.substr(8,2);
    var calmon = ctgl.substr(5,2);
    var calyear = ctgl.substr(0,4);

    if(curday == "" || curmon=="" || curyear=="" || calday=="" || calmon=="" || calyear=="")
        {
            //alert("please fill all the values and click go -");
        }   
        else
        {
            var curd = new Date(curyear,curmon-1,curday);
            var cald = new Date(calyear,calmon-1,calday);
            
            var diff =  Date.UTC(curyear,curmon,curday,0,0,0) - Date.UTC(calyear,calmon,calday,0,0,0);

            var dife = datediff(curd,cald);
            vobj = document.getElementById(objID);
            vobj.value = dife[0]+" tahun "+dife[1]+" bulan "+dife[2]+" hari";
            }
    }

    function calage1(ctgl, objID)
    {
        
    var calday = ctgl.substr(0,2);
    var calmon = ctgl.substr(3,2);
    var calyear = ctgl.substr(6,4);

    if(curday == "" || curmon=="" || curyear=="" || calday=="" || calmon=="" || calyear=="")
        {
            //alert("please fill all the values and click go -");
        }   
        else
        {
            var curd = new Date(curyear,curmon-1,curday);
            var cald = new Date(calyear,calmon-1,calday);
            
            var diff =  Date.UTC(curyear,curmon,curday,0,0,0) - Date.UTC(calyear,calmon,calday,0,0,0);

            var dife = datediff(curd,cald);
            vobj = document.getElementById(objID);
            vobj.value = dife[0]+" tahun "+dife[1]+" bulan "+dife[2]+" hari";
            }
    }

    $(document).ajaxComplete(function() {
        $('[data-toggle="tooltip"]').tooltip({
            container: "body",
            placement: "top"
        });
        $(".select2").select2();
        $('[data-toggle="popover"]').popover();
    });
    // Initialize Treeview for sidebar menu
    $(function() {
        $('[data-widget="treeview"]').Treeview();
    });

 /* })(window, document, jQuery); */