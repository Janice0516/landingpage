        //dom
        function setDomVisible(id, visible) {
            if(visible == 'flex'){
                document.getElementById(id).style.display = visible; 
                $("#"+id).addClass("from-below"); 
                setTimeout(function(){$("#"+id).addClass("effeckt-show");},300); 
            }else{
                $("#"+id).removeClass("effeckt-show"); 
                document.getElementById(id).style.display = visible;
            }
        }
        //STAR
        function intChoose() {
            setDomVisible("intBgDiv", "none");
            setDomVisible("ageBgDiv", "flex");
        }
        //Q1
        function ageChoose(age) {
            try {
                setDomVisible("ageBgDiv", "none");
                if (age < 23) { //提示不符合要求
                    setDomVisible("tipBgDiv", "flex");
                } else {
                    setDomVisible("timeBgDiv", "flex");
                }
            } catch (e) {
                setDomVisible("tipBgDiv", "flex");
            }
        }
        //Q2
        function timeChoose(time) {
            setDomVisible("timeBgDiv", "none");
            setDomVisible("gcashBgDiv", "flex");
        }
        //Q3
        function gcashChoose(time) {
            setDomVisible("gcashBgDiv", "none");
            setDomVisible("dailyBgDiv", "flex");
        }
        //Q5
        function showLoading(time) {
            setDomVisible("dailyBgDiv", "none");
            setDomVisible("loadBgDiv", "flex");
            alertSet();
        }