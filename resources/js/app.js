gsap.from("h3", {
    opacity: "0",
    duration: "1",
    delay: "0.5",
    x: "-120"
})



var mm = gsap.matchMedia();

mm.add("(min-width:640px)",()=>{
    var tla = gsap.timeline({
        scrollTrigger:{
            trigger:"#page1",
            scroller:"body",
            pin:true,
            scrub:3,
            start:"top 5%",
            end:"top -300%"
        }
    })

    tla.from("#rectangle",{
        x:-2000
    }
    )

    tla.from("#page1 #box1",{
        x:-800
    })

    tla.from("#page1 #box2",{
        x:-900
    })

    tla.from("#page1 #box3",{
        x:-1200
    })
})

mm.add("(max-width:639px)", () => {

    let tla = gsap.timeline({
        scrollTrigger: {
            trigger: "#page1",
            scroller: "body",
            pin: true,
            scrub: 1,
            start: "top top",
            end: "+=2000",
            invalidateOnRefresh: true,
            anticipatePin: 1
        }
    });

    tla.from("#rectangle", {
        x: -700
    });

    tla.from("#page1 #box1", {
        x: -700
    });

    tla.from("#page1 #box2", {
        x: -700
    });

    tla.from("#page1 #box3", {
        x: -700
    });

});


// lg:relative absolute md:left-100 md:top-3 not-sm:left-7 not-sm:top-23
