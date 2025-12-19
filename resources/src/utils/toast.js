import Vue from "vue";

export function showToast(message, variant = "success", title = "") {
    Vue.prototype.$bvToast.toast(message, {
        title: title || (variant === "success" ? "Success" : "Error"),
        variant: variant,
        solid: true,
    });
}