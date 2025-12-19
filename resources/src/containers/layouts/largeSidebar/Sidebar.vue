<template>
    <div
        class="side-content-wrap"
        @mouseenter="isMenuOver = true"
        @mouseleave="isMenuOver = false"
        @touchstart="isMenuOver = true"
    >
        <vue-perfect-scrollbar
            :settings="{ suppressScrollX: true, wheelPropagation: false }"
            :class="{ open: getSideBarToggleProperties.isSideNavOpen }"
            ref="myData"
            class="sidebar-left rtl-ps-none ps scroll"
        >
            <div>
                <ul class="navigation-left">
                    <li
                        @mouseenter="toggleSubMenu"
                        :class="{ active: selectedParentMenu == 'transits' }"
                        class="nav-item"
                        data-item="transits">
                        <router-link
                            tag="a"
                            class="nav-item-hold"
                            to="/app/transits"
                        >
                            <i class="nav-icon i-Helicopter"></i>
                            <span class="nav-text">{{ $t("transits") }}</span>
                        </router-link>
                    </li>



                    <li
                        @mouseenter="toggleSubMenu"
                        :class="{ active: selectedParentMenu == 'stations' }"
                        class="nav-item"
                        data-item="stations">
                        <router-link
                            tag="a"
                            class="nav-item-hold"
                            to="/app/stations"
                        >
                            <i class="nav-icon i-Bar-Chart"></i>
                            <span class="nav-text">{{ $t("stations") }}</span>
                        </router-link>
                    </li>


                    <li
                        
                        @mouseenter="toggleSubMenu"
                        :class="{ active: selectedParentMenu == 'People' }"
                        class="nav-item"
                        data-item="People"
                        :data-submenu="true"
                    >
                        <a class="nav-item-hold" href="#">
                            <i class="nav-icon i-Business-Mens"></i>
                            <span class="nav-text">{{ $t("People") }}</span>
                        </a>
                        <div class="triangle"></div>
                    </li>
                    
                </ul>
            </div>
        </vue-perfect-scrollbar>

        <vue-perfect-scrollbar
            :class="{ open: getSideBarToggleProperties.isSecondarySideNavOpen }"
            :settings="{ suppressScrollX: true, wheelPropagation: false }"
            class="sidebar-left-secondary ps rtl-ps-none">
            <div ref="sidebarChild">
             
                <!-- People -->
                <ul
                    class="childNav d-none"
                    data-parent="People"
                    :class="{ 'd-block': selectedParentMenu == 'People' }">
                   
                    <li  class="nav-item">
                        <router-link tag="a" class to="/app/People/Users">
                            <i class="nav-icon i-Administrator"></i>
                            <span class="item-name">{{ $t("Users") }}</span>
                        </router-link>
                    </li>

                </ul>
            </div>
        </vue-perfect-scrollbar>
        <div
            @click="removeOverlay()"
            class="sidebar-overlay"
            :class="{ open: getSideBarToggleProperties.isSecondarySideNavOpen }"
        ></div>
    </div>
    <!--=============== Left side End ================-->
</template>

<script>
import Topnav from "./TopNav";
import { isMobile } from "mobile-device-detect";

import { mapGetters, mapActions } from "vuex";

export default {
    components: {
        Topnav,
    },

    data() {
        return {
            isDisplay: true,
            isMenuOver: false,
            isStyle: true,
            selectedParentMenu: "",
            isMobile,
        };
    },
    mounted() {
        this.toggleSelectedParentMenu();
        window.addEventListener("resize", this.handleWindowResize);
        document.addEventListener("click", this.returnSelectedParentMenu);
        this.handleWindowResize();
    },

    beforeDestroy() {
        document.removeEventListener("click", this.returnSelectedParentMenu);
        window.removeEventListener("resize", this.handleWindowResize);
    },

    computed: {
        ...mapGetters([
            "getSideBarToggleProperties",
            
            "is_unique_product_identifier_set",
            "expiry_sat",
        ]),
    },

    methods: {
        ...mapActions([
            "changeSecondarySidebarProperties",
            "changeSecondarySidebarPropertiesViaMenuItem",
            "changeSecondarySidebarPropertiesViaOverlay",
            "changeSidebarProperties",
        ]),

        handleWindowResize() {
            if (window.innerWidth <= 1200) {
                if (this.getSideBarToggleProperties.isSideNavOpen) {
                    this.changeSidebarProperties();
                }
                if (this.getSideBarToggleProperties.isSecondarySideNavOpen) {
                    this.changeSecondarySidebarProperties();
                }
            } else {
                if (!this.getSideBarToggleProperties.isSideNavOpen) {
                    this.changeSidebarProperties();
                }
            }
        },
        toggleSelectedParentMenu() {
            const currentParentUrl = this.$route.path
                .split("/")
                .filter((x) => x !== "")[1];
            if (currentParentUrl !== undefined || currentParentUrl !== null) {
                this.selectedParentMenu = currentParentUrl.toLowerCase();
            } else {
                this.selectedParentMenu = "dashboard";
            }
        },
        toggleSubMenu(e) {
            let hasSubmenu = e.target.dataset.submenu;
            let parent = e.target.dataset.item;

            if (hasSubmenu) {
                this.selectedParentMenu = parent;

                this.changeSecondarySidebarPropertiesViaMenuItem(true);
            } else {
                this.selectedParentMenu = parent;
                this.changeSecondarySidebarPropertiesViaMenuItem(false);
            }
        },

        removeOverlay() {
            this.changeSecondarySidebarPropertiesViaOverlay();
            if (window.innerWidth <= 1200) {
                this.changeSidebarProperties();
            }
            this.toggleSelectedParentMenu();
        },
        returnSelectedParentMenu() {
            if (!this.isMenuOver) {
                this.toggleSelectedParentMenu();
            }
        },

        toggleSidebarDropdwon(event) {
            let dropdownMenus = this.$el.querySelectorAll(
                ".dropdown-sidemenu.open"
            );

            event.currentTarget.classList.toggle("open");

            dropdownMenus.forEach((dropdown) => {
                dropdown.classList.remove("open");
            });
        },
    },
    //----------------------------- Created function-------------------
    created() {
    },
};
</script>

<style lang="" scoped></style>
