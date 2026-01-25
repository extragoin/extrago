/*
topSVGDivider.ct = <path d="M1000,0l-500,98l-500,-98l0,100l1000,0l0,-100Z" />;
topSVGDivider.cti = <path d="M500,2l500,98l-1000,0l500,-98Z" />;
topSVGDivider.ctd = <Fragment><path d="M1000,0l-500,98l-500,-98l0,100l1000,0l0,-100Z" style={ { opacity: 0.4 } } /><path d="M1000,20l-500,78l-500,-78l0,80l1000,0l0,-80Z" /></Fragment>;
topSVGDivider.ctdi = <Fragment><path d="M500,2l500,78l0,20l-1000,0l0,-20l500,-78Z" style={ { opacity: 0.4 } } /><path d="M500,2l500,98l-1000,0l500,-98Z" /></Fragment>;
topSVGDivider.sltl = <path d="M1000,0l-1000,100l1000,0l0,-100Z" />;
topSVGDivider.sltli = <path d="M0,100l1000,-100l-1000,0l0,100Z" />;
topSVGDivider.sltr = <path d="M0,0l1000,100l-1000,0l0,-100Z" />;
topSVGDivider.sltri = <path d="M1000,100l-1000,-100l1000,0l0,100Z" />;
topSVGDivider.crv = <path d="M1000,100c0,0 -270.987,-98 -500,-98c-229.013,0 -500,98 -500,98l1000,0Z" />;
topSVGDivider.crvi = <path d="M1000,0c0,0 -270.987,98 -500,98c-229.013,0 -500,-98 -500,-98l0,100l1000,0l0,-100Z" />;
topSVGDivider.crvl = <path d="M1000,100c0,0 -420.987,-98 -650,-98c-229.013,0 -350,98 -350,98l1000,0Z" />;
topSVGDivider.crvli = <path d="M1000,0c0,0 -420.987,98 -650,98c-229.013,0 -350,-98 -350,-98l0,100l1000,0l0,-100Z" />;
topSVGDivider.crvr = <path d="M1000,100c0,0 -120.987,-98 -350,-98c-229.013,0 -650,98 -650,98l1000,0Z" />;
topSVGDivider.crvri = <path d="M1000,0c0,0 -120.987,98 -350,98c-229.013,0 -650,-98 -650,-98l0,100l1000,0l0,-100Z" />;
topSVGDivider.wave = <path d="M1000,40c0,0 -120.077,-38.076 -250,-38c-129.923,0.076 -345.105,78 -500,78c-154.895,0 -250,-30 -250,-30l0,50l1000,0l0,-60Z" />;
topSVGDivider.wavei = <path d="M0,40c0,0 120.077,-38.076 250,-38c129.923,0.076 345.105,78 500,78c154.895,0 250,-30 250,-30l0,50l-1000,0l0,-60Z" />;
topSVGDivider.waves = <Fragment><path d="M1000,40c0,0 -120.077,-38.076 -250,-38c-129.923,0.076 -345.105,78 -500,78c-154.895,0 -250,-30 -250,-30l0,50l1000,0l0,-60Z" /><path d="M1000,40c0,0 -120.077,-38.076 -250,-38c-129.923,0.076 -345.105,73 -500,73c-154.895,0 -250,-45 -250,-45l0,70l1000,0l0,-60Z" style={ { opacity: 0.4 } } /><path d="M1000,40c0,0 -120.077,-38.076 -250,-38c-129.923,0.076 -345.105,68 -500,68c-154.895,0 -250,-65 -250,-65l0,95l1000,0l0,-60Z" style={ { opacity: 0.4 } } /></Fragment>;
topSVGDivider.wavesi = <Fragment><path d="M0,40c0,0 120.077,-38.076 250,-38c129.923,0.076 345.105,78 500,78c154.895,0 250,-30 250,-30l0,50l-1000,0l0,-60Z" /><path d="M0,40c0,0 120.077,-38.076 250,-38c129.923,0.076 345.105,73 500,73c154.895,0 250,-45 250,-45l0,70l-1000,0l0,-60Z" style={ { opacity: 0.4 } } /><path d="M0,40c0,0 120.077,-38.076 250,-38c129.923,0.076 345.105,68 500,68c154.895,0 250,-65 250,-65l0,95l-1000,0l0,-60Z" style={ { opacity: 0.4 } } /></Fragment>;
topSVGDivider.mtns = <Fragment><path d="M1000,50l-182.69,-45.286l-292.031,61.197l-190.875,-41.075l-143.748,28.794l-190.656,-23.63l0,70l1000,0l0,-50Z" style={ { opacity: 0.4 } } /><path d="M1000,57l-152.781,-22.589l-214.383,19.81l-159.318,-21.471l-177.44,25.875l-192.722,5.627l-103.356,-27.275l0,63.023l1000,0l0,-43Z" /></Fragment>;
topSVGDivider.littri = <path d="M500,2l25,98l-50,0l25,-98Z" />;
topSVGDivider.littrii = <path d="M1000,100l-1000,0l0,-100l475,0l25,98l25,-98l475,0l0,100Z" />;
*/ 

Vvveb.ComponentsGroup['Elements'] = [
"elements/section", 
"elements/footer", 
"elements/header", 
"elements/icon",
"elements/gallery",
"elements/slider",
"elements/menu",
"elements/logo",
"elements/tabs",
"elements/accordion",
"elements/flip-box",
"elements/counter",
"elements/contact-form",
"elements/svg-icon",
"elements/blockquote",
//counter
//contact form
//flip box - https://www.w3schools.com/howto/howto_css_flip_box.asp
];

// Section
/*
 content
	- hide on desktop
	- hide on tablet
	- hide on mobile
 style
	- background
		- image
			- url 
			- size - cover / contain /auto
			- attachement - scroll / fixed / parallax
			- position
				- top 
				- left
			- size
				- width
				- height
		- video
			- native
			- yotube 
			- vimeo
			- url
		- slider?	
		- color
	- background overlay
		-color
			- color
		- gradient
			- type - linear / radial
			- color
			- secondary color
			- angle 
			- position
			
		- opacity
		- blend mode

	- separator 
		- top
			- divider
			- color
			- width
			- height
		- bottom
	- padding
	- margin
*/ 



//Icon
Vvveb.Components.add("elements/icon", {
    nodes: ["i.icon"],
    name: "Icon",
    image: "icons/star.svg",
    html: `<i class="font-icon la la-star"></i>`,
    properties: [
	]
});   

Vvveb.Components.add("elements/svg-icon", {
    nodes: ["svg"],
    name: "Svg Icon",
    image: "icons/star.svg",
    html: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" width="32" height="32">
    <path d="M 30.335938 12.546875 L 20.164063 11.472656 L 16 2.132813 L 11.835938 11.472656 L 1.664063 12.546875 L 9.261719 19.394531 L 7.140625 29.398438 L 16 24.289063 L 24.859375 29.398438 L 22.738281 19.394531 Z"/>
    </svg>`,
    properties: [
		  {
			name: "Width",
			key: "width",
			htmlAttr: "width",
			inputtype: RangeInput,
			data:{
				max: 640,
				min:6,
				step:1
			}
		   }, {
			name: "Height",
			key: "height",
			htmlAttr: "height",
			inputtype: RangeInput,
			data:{
				max: 640,
				min:6,
				step:1
		   },
		}
	]
});   

//Gallery
Vvveb.Components.add("elements/gallery", {
    nodes: ["i.icon"],
    name: "Gallery",
    image: "icons/images.svg",
    html: `<section>
				<div class="container>
					<h1>Container</h1>
				</div>
			</section>`,
    properties: [
	]
});  

//Slider
Vvveb.Components.add("elements/slider", {
    nodes: ["i.icon"],
    name: "Slider",
    image: "icons/slider.svg",
    html: `<section>
				<div class="container>
					<h1>Container</h1>
				</div>
			</section>`,
    properties: [
		  {
			name: "Width",
			key: "width",
			htmlAttr: "width",
			inputtype: RangeInput,
			data:{
				max: 640,
				min:6,
				step:1
			}
		   }, {
			name: "Height",
			key: "height",
			htmlAttr: "height",
			inputtype: RangeInput,
			data:{
				max: 640,
				min:6,
				step:1
		   },
		}
	]
}); 	

//Menu
Vvveb.Components.add("elements/Menu", {
    nodes: ["i.icon"],
    name: "menu",
    image: "icons/navbar.svg",
    html: `<section>
				<div class="container>
					<h1>Container</h1>
				</div>
			</section>`,
    properties: [
	]
}); 	

//Logo
Vvveb.Components.add("elements/logo", {
    nodes: ["i.icon"],
    name: "Logo",
    image: "icons/logo.svg",
    html: `<section>
				<div class="container>
					<h1>Container</h1>
				</div>
			</section>`,
    properties: [
	]
}); 	

//Tabs
Vvveb.Components.add("elements/tabs", {
    nodes: ["i.icon"],
    name: "Tabs",
    image: "icons/tabs.svg",
    html: `<section>
				<div class="container>
					<h1>Container</h1>
				</div>
			</section>`,
    properties: [
	]
}); 	

//Accordion
Vvveb.Components.add("elements/accordion", {
    nodes: ["i.icon"],
    name: "Accordeon",
    image: "icons/accordion.svg",
    html: `<section>
				<div class="container>
					<h1>Container</h1>
				</div>
			</section>`,
    properties: [
	]
}); 

Vvveb.Components.add("elements/flip-box", {
    nodes: [".flip-box"],
    name: "Flip box",
    image: "icons/flipbox.svg",
    html: `<i class="font-icon la la-star"></i>`,
    properties: [
	]
});   

Vvveb.Components.add("elements/contact-form", {
    nodes: [".contact-form"],
    name: "Contact form",
    image: "icons/envelope.svg",
    html: `<i class="font-icon la la-star"></i>`,
    properties: [
	]
});   

Vvveb.Components.add("elements/counter", {
    nodes: [".counter"],
    name: "Counter",
    image: "icons/stopwatch.svg",
    html: `<i class="font-icon la la-star"></i>`,
    properties: [
	]
});   

let ComponentSectionContent = [{
        name: "Text",
        key: "text",
        htmlAttr: "innerHTML",
        inputtype: TextInput
    }, {
        name: "Name",
        key: "name",
        htmlAttr: "name",
        inputtype: TextInput
    }, {
        name: "Type",
        key: "type",
		htmlAttr: "type",
        inputtype: SelectInput,
        data: {
			options: [{
				value: "button",
				text: "button"
			}, {	
				value: "reset",
				text: "reset"
			}, {
				value: "submit",
				text: "submit"
			}],
		}
   	},{
        name: "Autofocus",
        key: "autofocus",
        htmlAttr: "autofocus",
        inputtype: CheckboxInput,
		inline:true,
        col:6,
   	},{
        name: "Disabled",
        section: 'style',
        key: "disabled",
        htmlAttr: "disabled",
        inputtype: CheckboxInput,		
		inline:true,
        col:6,
}];
   

let ComponentSectionStyle =  [{
        name: "Text1",
        key: "text1",
        htmlAttr: "innerHTML",
        inputtype: TextInput,
        section: style_section,
    }, {
        name: "Name1",
        key: "name1",
        htmlAttr: "name",
        inputtype: TextInput,
        section: style_section,
    }, {
        name: "Type1",
        key: "type1",
		htmlAttr: "type",
        inputtype: SelectInput,
        section: style_section,
        data: {
			options: [{
				value: "button",
				text: "button"
			}, {	
				value: "reset",
				text: "reset"
			}, {
				value: "submit",
				text: "submit"
			}],
		}
   	},{
        name: "Autofocus1",
        key: "autofocus1",
        htmlAttr: "autofocus",
        inputtype: CheckboxInput,
		inline:true,
        col:6,
        section: style_section
   	},{
        name: "Disabled1",
        key: "disabled1",
        htmlAttr: "disabled",
        inputtype: CheckboxInput,		
		inline:true,
        col:6,
        section: style_section,
}];


Vvveb.Components.add("elements/section", {
    nodes: ["section"],
    name: "Section",
    image: "icons/stream-solid.svg",
    html: `<section>
				<div class="container>
					<h1>Container</h1>
				</div>
			</section>`,
    properties: [
		...ComponentSectionContent, 
		...ComponentSectionStyle
	]
});   



