(function ($) {
	"use strict";

	var WISHLIST_KEY = "bwWishlist";
	var desktopCollapsed = false;

	function storageGet(key) {
		try {
			return localStorage.getItem(key);
		} catch (error) {
			return null;
		}
	}

	function storageSet(key, value) {
		try {
			localStorage.setItem(key, value);
		} catch (error) {
			// Ignore storage write failures in strict/private browser modes.
		}
	}

	function isTabletViewport() {
		return window.innerWidth >= 768 && window.innerWidth < 1200;
	}

	function setSidebarCollapsed(collapsed) {
		var $sidebar = $("#sidebar");
		var $toggleBtn = $("#sidebar-collapse i");
		$sidebar.toggleClass("sidebar-collapsed", collapsed);
		if ($toggleBtn.length) {
			$toggleBtn.attr("class", collapsed ? "bi bi-layout-sidebar" : "bi bi-layout-sidebar-inset");
		}
	}

	window.openSidebar = function () {
		$("#sidebar").addClass("sidebar-open").attr("aria-hidden", "false");
		$("#menu-toggle").attr("aria-expanded", "true");
		setSidebarCollapsed(isTabletViewport() || desktopCollapsed);
		$("#backdrop").addClass("backdrop-show");
		$("body").css("overflow", "hidden");
	};

	window.closeSidebar = function () {
		$("#sidebar").removeClass("sidebar-open").attr("aria-hidden", "true");
		$("#menu-toggle").attr("aria-expanded", "false");
		$("#backdrop").removeClass("backdrop-show");
		$("body").css("overflow", "visible");
	};

	function debounce(fn, delay) {
		var timer;
		return function () {
			var context = this;
			var args = arguments;
			clearTimeout(timer);
			timer = setTimeout(function () {
				fn.apply(context, args);
			}, delay);
		};
	}

	function getWishlist() {
		try {
			var raw = storageGet(WISHLIST_KEY);
			var list = raw ? JSON.parse(raw) : [];
			return Array.isArray(list) ? list : [];
		} catch (error) {
			return [];
		}
	}

	function saveWishlist(items) {
		storageSet(WISHLIST_KEY, JSON.stringify(items));
	}

	function isInWishlist(productId) {
		return getWishlist().some(function (item) {
			return String(item.id) === String(productId);
		});
	}

	function normalizeProductData($btn) {
		return {
			id: String($btn.data("id") || ""),
			name: String($btn.data("name") || ""),
			price: String($btn.data("price") || "0"),
			image: String($btn.data("image") || ""),
			url: String($btn.data("url") || "viewproduct.php")
		};
	}

	function syncWishlistButtons() {
		$(".wishlist-toggle").each(function () {
			var $btn = $(this);
			var productId = String($btn.data("id") || "");
			if (!productId) {
				return;
			}

			var active = isInWishlist(productId);
			$btn.toggleClass("is-active", active);
			$btn.find("i").attr("class", active ? "bi bi-heart-fill" : "bi bi-heart");
		});
	}

	function renderWishlistPage() {
		var grid = document.getElementById("wishlist-grid");
		var empty = document.getElementById("wishlist-empty");
		if (!grid || !empty) {
			return;
		}

		var items = getWishlist();
		if (!items.length) {
			empty.hidden = false;
			grid.innerHTML = "";
			return;
		}

		empty.hidden = true;
		var html = items.map(function (item) {
			return ""
				+ "<article class='bw-product-card wishlist-item'>"
				+ "  <div class='box-img'>"
				+ "    <button class='wishlist-btn wishlist-remove' type='button' aria-label='Remove from wishlist' data-id='" + item.id + "'><i class='bi bi-heart-fill'></i></button>"
				+ "    <a href='" + item.url + "'><img src='" + item.image + "' alt='" + item.name.replace(/'/g, "&#39;") + "' loading='lazy' decoding='async'></a>"
				+ "  </div>"
				+ "  <div class='bw-product-content'>"
				+ "    <h3 class='product-title'>" + item.name + "</h3>"
				+ "    <p class='price'>₹" + item.price + "/-</p>"
				+ "    <a class='cart-btn' href='" + item.url + "'>View Product</a>"
				+ "  </div>"
				+ "</article>";
		}).join("");

		grid.innerHTML = html;
	}

	function setupNotificationPanel() {
		var toggleBtn = document.querySelector(".notification-toggle");
		var panel = document.getElementById("notificationPanel");
		if (!toggleBtn || !panel) {
			return;
		}

		toggleBtn.addEventListener("click", function (event) {
			event.stopPropagation();
			var isOpen = panel.classList.toggle("is-open");
			toggleBtn.setAttribute("aria-expanded", isOpen ? "true" : "false");
			panel.setAttribute("aria-hidden", isOpen ? "false" : "true");
		});

		document.addEventListener("click", function (event) {
			if (!panel.contains(event.target) && !toggleBtn.contains(event.target)) {
				panel.classList.remove("is-open");
				toggleBtn.setAttribute("aria-expanded", "false");
				panel.setAttribute("aria-hidden", "true");
			}
		});
	}

	function initScrollReveal() {
		var revealTargets = document.querySelectorAll(".bw-product-card, .bw-category-card, .category-card, .deal-content, .bw-panel, .card, .brand-item");
		if (!revealTargets.length) {
			return;
		}

		var reducedMotion = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
		if (reducedMotion || !("IntersectionObserver" in window)) {
			revealTargets.forEach(function (element) {
				element.classList.add("fade-in", "show");
			});
			return;
		}

		revealTargets.forEach(function (element) {
			element.classList.add("fade-in");
		});

		var observer = new IntersectionObserver(function (entries, currentObserver) {
			entries.forEach(function (entry) {
				if (entry.isIntersecting) {
					entry.target.classList.add("show");
					currentObserver.unobserve(entry.target);
				}
			});
		}, {
			threshold: 0.12,
			rootMargin: "0px 0px -8% 0px"
		});

		revealTargets.forEach(function (element) {
			observer.observe(element);
		});
	}

	function initHeaderSearch() {
		var trigger = document.getElementById("header-search-trigger");
		var input = document.getElementById("header-search-input");
		var cancel = document.getElementById("header-search-cancel");
		var clearButton = document.getElementById("header-search-clear");
		var nav = trigger ? trigger.closest(".header-search-nav") : null;
		var dropdown = document.getElementById("header-search-dropdown");
		var results = document.getElementById("header-search-results");
		var loading = document.getElementById("header-search-loading");
		var timer = null;
		var activeSearchController = null;
		var searchRequestToken = 0;

		if (!trigger || !input || !cancel || !clearButton || !nav || !dropdown || !results || !loading) {
			return;
		}

		function syncSearchActionIcons(query) {
			var hasQuery = String(query || "").trim().length > 0;
			nav.classList.toggle("has-query", hasQuery);
			clearButton.classList.toggle("is-visible", hasQuery);
		}

		function escapeHtml(value) {
			return String(value || "")
				.replace(/&/g, "&amp;")
				.replace(/</g, "&lt;")
				.replace(/>/g, "&gt;")
				.replace(/\"/g, "&quot;")
				.replace(/'/g, "&#039;");
		}

		function formatPrice(value) {
			var num = Number(value || 0);
			return num.toLocaleString("en-IN", { maximumFractionDigits: 0 });
		}

		function renderMessage(message) {
			results.innerHTML = "<div class='header-search-empty is-visible'>" + escapeHtml(message) + "</div>";
		}

		function renderItems(items) {
			if (!items || !items.length) {
				renderMessage("No products found.");
				return;
			}

			results.innerHTML = items.map(function (item) {
				var image = escapeHtml(item.image || "");
				var name = escapeHtml(item.productname || "Product");
				var cat = escapeHtml(item.catname || "Category");
				var subcat = item.subcatname ? " / " + escapeHtml(item.subcatname) : "";
				var price = formatPrice(item.productprice);
				var id = Number(item.id || 0);

				return ""
					+ "<a class='header-search-item' href='product-detail.php?id=" + id + "'>"
					+ "<img src='images/products/" + image + "' alt='" + name + "' loading='lazy' decoding='async'>"
					+ "<div class='header-search-meta'>"
					+ "<p class='header-search-name'>" + name + "</p>"
					+ "<p class='header-search-cat'>" + cat + subcat + "</p>"
					+ "<p class='header-search-price'>₹" + price + "</p>"
					+ "</div>"
					+ "</a>";
			}).join("");
		}

		function openDropdown() {
			dropdown.classList.add("is-open");
			dropdown.setAttribute("aria-hidden", "false");
		}

		function closeDropdown() {
			dropdown.classList.remove("is-open");
			dropdown.setAttribute("aria-hidden", "true");
		}

		function abortActiveSearch() {
			if (activeSearchController) {
				activeSearchController.abort();
				activeSearchController = null;
			}
		}

		function openSearchMode() {
			document.body.classList.add("header-search-active");
			trigger.setAttribute("aria-expanded", "true");
			input.disabled = false;
			window.setTimeout(function () {
				input.focus();
			}, 140);
		}

		function closeSearchMode() {
			abortActiveSearch();
			clearTimeout(timer);
			document.body.classList.remove("header-search-active");
			trigger.setAttribute("aria-expanded", "false");
			input.disabled = true;
			input.value = "";
			syncSearchActionIcons("");
			closeDropdown();
		}

		function runSearch(query) {
			if (!document.body.classList.contains("header-search-active")) {
				return;
			}

			openDropdown();
			syncSearchActionIcons(query);
			if (!query) {
				abortActiveSearch();
				loading.classList.remove("is-visible");
				results.innerHTML = "";
				closeDropdown();
				return;
			}

			abortActiveSearch();
			activeSearchController = new AbortController();
			var requestToken = ++searchRequestToken;
			loading.classList.add("is-visible");
			fetch("explore_search.php?q=" + encodeURIComponent(query), {
				method: "GET",
				credentials: "same-origin",
				signal: activeSearchController.signal,
				headers: {
					"X-Requested-With": "XMLHttpRequest"
				}
			}).then(function (res) {
				return res.json();
			}).then(function (data) {
				if (requestToken !== searchRequestToken) {
					return;
				}
				if (!data || data.success !== true) {
					renderItems([]);
					return;
				}
				renderItems(Array.isArray(data.products) ? data.products : []);
			}).catch(function (error) {
				if (error && error.name === "AbortError") {
					return;
				}
				renderItems([]);
			}).finally(function () {
				if (requestToken !== searchRequestToken) {
					return;
				}
				loading.classList.remove("is-visible");
			});
		}

		trigger.addEventListener("click", function () {
			if (!document.body.classList.contains("header-search-active")) {
				openSearchMode();
				return;
			}
			input.focus();
		});

		cancel.addEventListener("click", function () {
			closeSearchMode();
		});

		input.addEventListener("focus", function () {
			if (!document.body.classList.contains("header-search-active")) {
				return;
			}
			runSearch(input.value.trim());
		});

		clearButton.addEventListener("click", function () {
			input.value = "";
			syncSearchActionIcons("");
			runSearch("");
			input.focus();
		});

		input.addEventListener("input", function () {
			clearTimeout(timer);
			var query = input.value.trim();
			syncSearchActionIcons(query);
			timer = setTimeout(function () {
				runSearch(query);
			}, 160);
		});

		document.addEventListener("keydown", function (event) {
			if (event.key === "Escape" && document.body.classList.contains("header-search-active")) {
				closeSearchMode();
			}
		});

		document.addEventListener("click", function (event) {
			var insideNav = event.target.closest(".header-search-nav");
			if (!insideNav && !dropdown.contains(event.target)) {
				closeDropdown();
			}
		});
	}

	$(document).on("click", ".wishlist-toggle", function (event) {
		event.preventDefault();
		var $btn = $(this);
		var data = normalizeProductData($btn);
		if (!data.id) {
			return;
		}

		var items = getWishlist();
		var index = items.findIndex(function (item) {
			return String(item.id) === data.id;
		});

		if (index > -1) {
			items.splice(index, 1);
		} else {
			items.push(data);
		}

		saveWishlist(items);
		syncWishlistButtons();
		renderWishlistPage();
	});

	$(document).on("click", ".wishlist-remove", function () {
		var id = String($(this).data("id") || "");
		if (!id) {
			return;
		}

		var next = getWishlist().filter(function (item) {
			return String(item.id) !== id;
		});
		saveWishlist(next);
		renderWishlistPage();
		syncWishlistButtons();
	});

	$(document).on("keydown", function (event) {
		if (event.key === "Escape") {
			window.closeSidebar();
			var notificationPanel = document.getElementById("notificationPanel");
			if (notificationPanel) {
				notificationPanel.classList.remove("is-open");
			}
		}
	});

	var onScroll = debounce(function () {
		var trigger = document.getElementById("back-to-top");
		if (!trigger) {
			return;
		}
		if (window.scrollY > 100) {
			$(trigger).fadeIn(100);
		} else {
			$(trigger).fadeOut(100);
		}
	}, 120);

	window.addEventListener("scroll", onScroll, { passive: true });

	$(document).on("click", "#back-to-top", function (e) {
		e.preventDefault();
		if ("scrollBehavior" in document.documentElement.style) {
			window.scrollTo({ top: 0, behavior: "smooth" });
			return;
		}
		window.scrollTo(0, 0);
	});

	function applyTheme(theme) {
		document.body.classList.add("theme-switching");
		window.setTimeout(function () {
			document.body.classList.remove("theme-switching");
		}, 220);

		if (theme === "bw-dark" || theme === "dark") {
			document.documentElement.setAttribute("data-theme", "dark");
			document.documentElement.style.colorScheme = "dark";
			document.body.setAttribute("data-theme", "dark");
			storageSet("bwTheme", "dark");
			return;
		}

		document.documentElement.removeAttribute("data-theme");
		document.documentElement.style.colorScheme = "light";
		document.body.removeAttribute("data-theme");
		storageSet("bwTheme", "bw-light");
	}

	function syncThemeToggleState() {
		var lightButton = document.getElementById("theme-option-light");
		var darkButton = document.getElementById("theme-option-dark");
		if (!lightButton || !darkButton) {
			return;
		}

		var isDarkTheme = document.body.getAttribute("data-theme") === "dark";
		lightButton.classList.toggle("is-active", !isDarkTheme);
		darkButton.classList.toggle("is-active", isDarkTheme);
		lightButton.setAttribute("aria-pressed", isDarkTheme ? "false" : "true");
		darkButton.setAttribute("aria-pressed", isDarkTheme ? "true" : "false");
	}

	var themeToggle = document.getElementById("theme-toggle");
	var lightThemeOption = document.getElementById("theme-option-light");
	var darkThemeOption = document.getElementById("theme-option-dark");
	var storedTheme = storageGet("bwTheme");
	if (storedTheme === "bw-dark" || storedTheme === "dark") {
		applyTheme("dark");
	} else {
		applyTheme("bw-light");
	}
	syncThemeToggleState();

	if (lightThemeOption) {
		lightThemeOption.addEventListener("click", function () {
			applyTheme("bw-light");
			syncThemeToggleState();
		});
	}

	if (darkThemeOption) {
		darkThemeOption.addEventListener("click", function () {
			applyTheme("dark");
			syncThemeToggleState();
		});
	}

	if (themeToggle) {
		var iconNode = themeToggle.querySelector("i");
		var textNode = themeToggle.querySelector("span");
		var setToggleText = function () {
			var isDark = document.body.getAttribute("data-theme") === "dark";
			if (textNode) {
				textNode.textContent = isDark ? "Switch To White" : "Switch To Black";
			}
			if (iconNode) {
				iconNode.className = isDark ? "bi bi-sun" : "bi bi-moon-stars";
			}
		};

		setToggleText();
		themeToggle.addEventListener("click", function () {
			var isDark = document.body.getAttribute("data-theme") === "dark";
			if (isDark) {
				applyTheme("bw-light");
			} else {
				applyTheme("dark");
			}
			setToggleText();
			syncThemeToggleState();
		});
	}

	$(document).on("click", ".size-chip", function () {
		$(this).closest(".size-group").find(".size-chip").removeClass("active");
		$(this).addClass("active");
	});

	$(document).on("click", ".color-chip", function () {
		$(this).closest(".color-group").find(".color-chip").removeClass("active");
		$(this).addClass("active");
	});

	$(document).on("mousedown touchstart", ".bw-btn, .cart-btn, .icon-button", function () {
		$(this).addClass("is-pressed");
	});

	$(document).on("mouseup mouseleave touchend", ".bw-btn, .cart-btn, .icon-button", function () {
		$(this).removeClass("is-pressed");
	});

	$(document).on("click", "#sidebar-collapse", function (event) {
		event.preventDefault();
		event.stopPropagation();
		if (isTabletViewport()) {
			setSidebarCollapsed(true);
			return;
		}
		desktopCollapsed = !desktopCollapsed;
		setSidebarCollapsed(desktopCollapsed);
	});

	window.addEventListener("resize", debounce(function () {
		if (!$("#sidebar").hasClass("sidebar-open")) {
			return;
		}
		setSidebarCollapsed(isTabletViewport() || desktopCollapsed);
	}, 120));

	document.addEventListener("DOMContentLoaded", function () {
		document.querySelectorAll("#sidebar .menu a").forEach(function (link) {
			var label = link.querySelector("span");
			if (label && !link.getAttribute("data-label")) {
				link.setAttribute("data-label", label.textContent.trim());
			}
		});
		setSidebarCollapsed(isTabletViewport());
		syncWishlistButtons();
		renderWishlistPage();
		setupNotificationPanel();
		initScrollReveal();
		initHeaderSearch();
	});
}(jQuery));
