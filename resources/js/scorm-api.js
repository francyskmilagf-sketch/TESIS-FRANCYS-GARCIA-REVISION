(function() {
    if (typeof window.SCORM_API !== 'undefined') return;

    var api = null;

    function findAPI(win, depth) {
        if (depth > 10) return null;
        if (!win) return null;
        try {
            if (win.API != null) return win.API;
            if (win.API_1484_11 != null) return win.API_1484_11;
        } catch (e) {}
        return findAPI(win.parent, depth + 1);
    }

    window.SCORM_API = {
        initialize: function() {
            if (api) return true;
            api = findAPI(window, 0);
            if (api && api.LMSInitialize) {
                try { api.LMSInitialize(''); } catch (e) {}
            }
            return api != null;
        },

        isReady: function() {
            return api != null;
        },

        setScore: function(raw, max, min) {
            if (!api) return;
            try {
                api.LMSSetValue('cmi.core.score.raw', String(raw));
                api.LMSSetValue('cmi.core.score.max', String(max));
                api.LMSSetValue('cmi.core.score.min', String(min || 0));
            } catch (e) {}
        },

        setStatus: function(status) {
            if (!api) return;
            try { api.LMSSetValue('cmi.core.lesson_status', status); } catch (e) {}
        },

        setLocation: function(loc) {
            if (!api) return;
            try { api.LMSSetValue('cmi.core.lesson_location', loc); } catch (e) {}
        },

        commit: function() {
            if (!api) return;
            try { api.LMSCommit(''); } catch (e) {}
        },

        finish: function() {
            if (!api) return;
            try { api.LMSFinish(''); } catch (e) {}
        }
    };

    document.addEventListener('DOMContentLoaded', function() {
        window.SCORM_API.initialize();
    });

    window.addEventListener('beforeunload', function() {
        window.SCORM_API.commit();
        window.SCORM_API.finish();
    });
})();
