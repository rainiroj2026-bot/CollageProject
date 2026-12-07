gsap.from("h3", {
    opacity: "0",
    duration: "1",
    delay: "0.5",
    x: "-120"
})



var tla = gsap.timeline({
    scrollTrigger:{
        trigger: "#page1",
        scroller: "body",
        scrub: 3,
        pin: true,
        markers:true,
        start:"top 0%",
        end: "top -300%"
    }
})

tla.from("#page1 #rectangle",{
    x:-1500
})

tla.from("#page1 #box1", {
    x:-900
})

tla.from("#page1 #box2", {
    x:-900
})

tla.from("#page1 #box3", {
    x:-1900
})

tla.from("#page1 #box4", {
    x:-1900
})
