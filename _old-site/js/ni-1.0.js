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
  
  w.$ = function(s){ return new getObj(s); };
  
  function getObj(sel, doc){
    
    doc = doc? doc : d;
    
    this.e = typeof sel === 'string'? d.querySelector(sel) : 
             typeof sel === 'object'? sel : 
             null;
             
    this.get = typeof sel === 'string'? d.querySelectorAll(sel) : false;
    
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

})(document, window);