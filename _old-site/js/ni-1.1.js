(function(d, w){

  Object.keys = Object.keys || function(o) 
  {    
    var r = [];
        
    for(var name in o) 
    {        
      if (o.hasOwnProperty(name))          
        r.push(name);    
    }    
  
    return r;
  }
  
  if (!Array.prototype.forEach) {
    Array.prototype.forEach = function (fn, scope) {
      for (var i = 0, len = this.length; i < len; ++i) {
        fn.call(scope || this, this[i], i, this);
      }
    }
  }
  
  w.$ = function(s){ return new getObj(s); };
  
  function getObj(sel, doc){
    
    doc = doc? doc : d;
    
    this.e = typeof sel === 'string'? d.querySelector(sel) : 
             typeof sel === 'object'? sel : 
             null;
             
    this.get = typeof sel === 'string'? Array.prototype.slice.call( d.querySelectorAll(sel) ) : false;
    
    this.css = function(){
      
      if(!this.e) return;
      
      if( this.css.arguments.length == 2 && typeof this.css.arguments[0] == 'string' )
        this.e.style[ this.css.arguments[0] ] = this.css.arguments[1];
      else if( this.css.arguments.length == 1 && typeof this.css.arguments[0] == 'object' )
        for(var x in Object.keys( this.css.arguments[0] ) )
          this.e.style[ Object.keys( this.css.arguments[0] )[x] ] = this.css.arguments[0][ Object.keys( this.css.arguments[0] )[x] ];
      else return;
      
      return this;
    }
    
    this.on = function(e, f){
      
      if(!this.e) return;
      
      this.e.addEventListener = this.e.addEventListener || function (ev, f, foo) { this.e.attachEvent('on' + ev, f); };
      this.e.addEventListener(e, f, false);
      
      return this;
    }
    
    this.ready = function( fn ){
      var DOMR = d.addEventListener? 'DOMContentLoaded' : 'readystatechange';
      this.e = this.e? this.e : document;
      this.on(DOMR, fn);
      return this;
    }
    
    if(typeof sel === 'function') this.ready( sel );
    else return this;
  
  }
  
  getObj.prototype.anim = function(o, speed, fn){
    
    var el = this.e,
        styName = Object.keys( o )[0],
        styProp = o[ Object.keys( o )[0] ],
        step = Math.abs( parseInt( el.style[ styName ] ) - parseInt( styProp ) ),
        tid;

    tid = w.setInterval( function(){
        doAnim( el, tid );
      }, speed/step );
    
    function doAnim( el, cid ){
      
      var fromProp = parseInt( el.style[ styName ] ),
          toProp = parseInt( styProp ),
          incDecFlag = toProp - fromProp;
          
      if( incDecFlag != 0 ) 
        el.style[ styName ] = ( fromProp + 1 * ( incDecFlag/Math.abs( incDecFlag ) ) ) + ( /(px)$/i.test( styProp )? 'px' : '' );
      else {
        w.clearInterval( cid );
        if( typeof fn === 'function' ) fn();
      }
      
    }
    
    return this;
  }
  
  getObj.prototype.animate = function(o, speed, fn){
    
    var props = Object.keys( o );
    
    console.log( typeof fn );
    
    for( var x in props )
    {
      var obj = {};
      obj[ props[x] ] = o[ props[x] ];
      this.anim( obj, speed, ( x == props.length - 1 && typeof fn === 'function'? fn : null ) );
    }
    
    return this;  
  }
  
  getObj.prototype.text = function(txt){    
    this.e.textContent = this.e.textContent || this.e.innerText;
    if(!txt) return this.e.textContent;
    else {
      this.e.textContent = txt;
      return this;  
    }  
  }
  
  getObj.prototype.html = function(html){    
    if(!html) return this.e.innerHTML;
    else {
      this.e.innerHTML = html;
      return this;  
    }  
  }
  
  getObj.prototype.prop = function(a, val){    
    if( this.prop.arguments.length == 1 ) 
      return this.e.getAttribute(a);
    else {
      this.e.setAttribute(a, val);
      return this;  
    }   
    return;
  }
  
  getObj.prototype.data = function(a, val){    
    if( this.data.arguments.length == 0 ) 
      return this.e.dataset;
    if( this.data.arguments.length == 1 ) 
      return this.e.dataset[a];
    else if( this.data.arguments.length == 2 )  {
      this.e.dataset[a] = val;
      return this;  
    }   
    return;
  }
  
  getObj.prototype.append = function(o){    
    this.e.appendChild(o);
    return this;
  }
  
  getObj.prototype.before = function(o){    
    this.e.parentNode.insertBefore(o, this.e);
    return this;
  }
  
  getObj.prototype.after = function(o){    
    this.e.parentNode.insertBefore(o, this.e.nextSibling);  
    return this;
  }
  
  getObj.prototype.remove = function(){    
    var o = this.e;
    this.e.parentNode.removeChild(this.e);  
    return o;
  }
  
  $.constructor.prototype.cookie = function(name, value, expires, path, domain, secure){
    
      if( $.cookie.arguments.length == 1 )
      {
        var cname = name + '=';
        var ca = d.cookie.split(';');
        for(var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) == ' ') {
                c = c.substring(1);
            }
            if (c.indexOf(cname) == 0) {
                return c.substring(cname.length, c.length);
            }
        }
        return '';  
      }
      else
      {
    		var today = new Date();
    		today.setTime(today.getTime());
    
    		if(expires) expires = expires * 1000 * 60 * 60 * 24;
    
    		var expires_date = new Date(today.getTime() + expires);
    
    		d.cookie = name + ' = ' + escape(value)
    		+ (expires? ';expires = ' + expires_date.toGMTString() : '')
    		+ (path? ';path = ' + path : '')
    		+ (domain? ';domain = ' + domain : '')
    		+ (secure? ';secure' : '');
    	}      
  }
  
  $.constructor.prototype.file = function(url){
    var el;
    if( /(\.css)$/i.test(url) ){
      el = d.createElement('link');
      el.setAttribute('rel', 'stylesheet');
      el.setAttribute('href', url);
    }else if( /(\.js)$/i.test(url) ) {
      el = d.createElement('script');
      el.setAttribute('type', 'text\/javascript');
      el.setAttribute('src', url);
    }
    $('head').get[0].appendChild(el);
  }
  
  $.constructor.prototype.ajax = function() {  
    var xhttp = new XMLHttpRequest()
        ps = $.ajax.arguments, 
        res, 
        url = typeof ps[0] === 'object'? ps[0].url : ps[0], 
        type = typeof ps[0] === 'object'? ps[0].type : ps[1], 
        done = typeof ps[0] === 'object'? ps[0].done : ps[2], 
        loading = typeof ps[0] === 'object'? ps[0].loading : ps[3];
    
    xhttp.onreadystatechange = function() {
      
      try {
        if (xhttp.readyState == 4 && xhttp.status == 200) {
          if(type == 'text') res = xhttp.responseText;
          else if(type == 'xml') res = xhttp.responseXML;
          else return;
          if( typeof done === 'function' ) done(res);
        }
        else if( typeof loading === 'function' ) {
          loading();
        }
      }
      catch(err) {
        var msg = (typeof err == 'string') ? err : ((e.message) ? e.message : 'Unknown Error');
    		console.log('Unable to proceed with data:\n' + msg);
    		return; 
      }
    
    };
    
    try { 
      xhttp.open('GET', url, true);
      xhttp.send(null);
    }
    catch(err) {
      var msg = (typeof err == 'string') ? err : ((e.message) ? e.message : 'Unknown Error');
  		console.log('Unable to get ' + type + ' data:\n' + msg);
  		return;  
    }
     
  }

})(document, window);