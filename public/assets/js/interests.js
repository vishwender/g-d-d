/* ================================================================
   INTERESTS PAGE — interests.js
   Mirrors: lib/screens/dashboardScreens/interests.dart
   Mode:    Received (default) | Sent
   Tabs:    Pending | Accepted | Rejected
   ================================================================ */

(function () {
  'use strict';

  const ALL_INTERESTS = window.ALL_INTERESTS || {};

  /* ----------------------------------------------------------------
     STATE
  ---------------------------------------------------------------- */
  let currentMode = 'received'; // 'received' | 'sent'
  let currentTab  = 'pending';  // 'pending'  | 'accepted' | 'rejected'
  const PAGE_SIZE = 20;
  let visibleCount = PAGE_SIZE;

  /* ----------------------------------------------------------------
     DOM REFS
  ---------------------------------------------------------------- */
  const btnReceived   = document.getElementById('btnReceived');
  const btnSent       = document.getElementById('btnSent');

  const tabs = {
    pending:  document.getElementById('tabPending'),
    accepted: document.getElementById('tabAccepted'),
    rejected: document.getElementById('tabRejected'),
  };
  const panels = {
    pending:  document.getElementById('panelPending'),
    accepted: document.getElementById('panelAccepted'),
    rejected: document.getElementById('panelRejected'),
  };
  const grids = {
    pending:  document.getElementById('gridPending'),
    accepted: document.getElementById('gridAccepted'),
    rejected: document.getElementById('gridRejected'),
  };
  const empties = {
    pending:  document.getElementById('emptyPending'),
    accepted: document.getElementById('emptyAccepted'),
    rejected: document.getElementById('emptyRejected'),
  };
  const skels = {
    pending:  document.getElementById('skelPending'),
    accepted: document.getElementById('skelAccepted'),
    rejected: document.getElementById('skelRejected'),
  };
  const badges = {
    pending:  document.getElementById('badgePending'),
    accepted: document.getElementById('badgeAccepted'),
    rejected: document.getElementById('badgeRejected'),
  };

  const loadMoreWrap  = document.getElementById('intLoadMore');
  const loadMoreBtn   = document.getElementById('intLoadMoreBtn');
  const loadMoreCount = document.getElementById('intLoadMoreCount');

  const toastEl    = document.getElementById('intToast');
  const toastIcon  = document.getElementById('intToastIcon');
  const toastMsg   = document.getElementById('intToastMsg');

  /* ----------------------------------------------------------------
     Get dataset key for current mode + tab
  ---------------------------------------------------------------- */
function getKey(mode, tab) {
    const map = {
        received: {
            pending: 'received_pending_interests',
            accepted: 'received_accepted_interests',
            rejected: 'received_rejected_interests'
        },
        sent: {
            pending: 'sent_pending_interests',
            accepted: 'sent_accepted_interests',
            rejected: 'sent_rejected_interests'
        }
    };

    return map[mode][tab];
}

  /* ----------------------------------------------------------------
     Build profile card HTML — same pattern as index.html
  ---------------------------------------------------------------- */
  function buildCard(profile, tab, delay) {
    const article = document.createElement('article');
    article.className = 'profile-card dashboard-profile-card int-animate';
    if (tab === 'rejected') article.classList.add('is-rejected');
    article.setAttribute('role', 'listitem');
    article.setAttribute('tabindex', '0');
    article.setAttribute('aria-label', profile.name + ', ' + profile.age);
    article.style.animationDelay = delay + 'ms';

    /* Accept / Reject buttons — only for received-pending */
    const actionBtns = (tab === 'pending' && currentMode === 'received')
      ? '<div class="int-card-actions">' +
          '<button class="int-action-btn accept" data-id="' + profile.id + '" aria-label="Accept interest from ' + profile.full_name + '">' +
            '<i data-lucide="check" width="12" height="12"></i> Accept' +
          '</button>' +
          '<button class="int-action-btn reject" data-id="' + profile.id + '" aria-label="Reject interest from ' + profile.full_name + '">' +
            '<i data-lucide="x" width="12" height="12"></i> Decline' +
          '</button>' +
        '</div>'
      : '';

    article.innerHTML = window.dashboardProfileCardMarkup(profile) + actionBtns;
    const status = document.createElement('span');
    status.className = 'profile-card-status-badge ' + tab;
    status.textContent = { pending: 'Pending', accepted: 'Accepted', rejected: 'Rejected' }[tab];
    article.querySelector('.profile-card-img-wrap').appendChild(status);
    if (profile.sentDate) {
      const date = document.createElement('p');
      date.className = 'dashboard-card-date';
      date.textContent = profile.sentDate;
      article.appendChild(date);
    }

    window.mountProfileCardActions(article, profile.id);

    /* Card click → profile detail */
    article.addEventListener('click', function (e) {
      if (e.target.closest('a, button')) return; // let button handle
      window.location.href = '/view-profile/' + profile.profile_id;
    });

    article.addEventListener('keydown', function (e) {
      if (e.target === article && e.key === 'Enter') {
        window.location.href = '/view-profile/' + profile.profile_id;
      }
    });

    /* Accept button */
    const acceptBtn = article.querySelector('.int-action-btn.accept');
    if (acceptBtn) {
      acceptBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        handleAction(profile.id, 'accept', article);
      });
    }

    /* Reject button */
    const rejectBtn = article.querySelector('.int-action-btn.reject');
    if (rejectBtn) {
      rejectBtn.addEventListener('click', function (e) {
        e.stopPropagation();
        handleAction(profile.id, 'reject', article);
      });
    }

    return article;
  }

  /* ----------------------------------------------------------------
     Accept / Reject action
  ---------------------------------------------------------------- */
async function handleAction(profileId, action, cardEl) {

    const pendingKey = getKey('received', 'pending');
    const dataset = ALL_INTERESTS[pendingKey];

    const idx = dataset.findIndex(function (p) {
        return p.id == profileId;
    });

    if (idx === -1) return;

    const profile = dataset[idx];

    const status = (action === 'accept') ? 1 : 2;

    try {

        const response = await fetch(updateInterestUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                member_id: profile.id,
                status: status
            })
        });

        if (!response.ok) {
            throw new Error('Failed to update status.');
        }

        const result = await response.json();

        if (!result.success) {
            showToast('!', result.message);
            return;
        }

        // Remove from pending
        dataset.splice(idx, 1);

        if (action === 'accept') {

            const acceptedKey = getKey('received', 'accepted');

            if (!ALL_INTERESTS[acceptedKey]) {
                ALL_INTERESTS[acceptedKey] = [];
            }

            ALL_INTERESTS[acceptedKey].unshift(profile);

            showToast('✅', profile.full_name + ' interest accepted!');

        } else {

            const rejectedKey = getKey('received', 'rejected');

            if (!ALL_INTERESTS[rejectedKey]) {
                ALL_INTERESTS[rejectedKey] = [];
            }

            ALL_INTERESTS[rejectedKey].unshift(profile);

            showToast('❌', 'Interest from ' + profile.full_name + ' declined.');
        }

        cardEl.style.transition = 'opacity 200ms ease, transform 200ms ease';
        cardEl.style.opacity = '0';
        cardEl.style.transform = 'scale(0.93)';

        setTimeout(function () {
            renderTab(currentTab);
            updateBadgesAndCounts();
        }, 220);

    } catch (error) {
        console.error(error);
        showToast('!', 'Unable to update interest status. Please try again.');
    }
}

  /* ----------------------------------------------------------------
     Render a tab panel
  ---------------------------------------------------------------- */
  function renderTab(tab) {
    const key      = getKey(currentMode, tab);
    const profiles = ALL_INTERESTS[key] || []; // newest first
    const grid     = grids[tab];
    const empty    = empties[tab];
    const skel     = skels[tab];

    if (grid)  grid.innerHTML  = '';
    if (skel)  skel.style.display = 'none';

    if (!profiles.length) {
      if (empty) empty.style.display  = '';
      updateLoadMore(0);
      return;
    }

    if (empty) empty.style.display = 'none';

    appendCards(tab, 0);
  }

  function appendCards(tab, from) {
    const profiles = ALL_INTERESTS[getKey(currentMode, tab)] || [];
    profiles.slice(from, visibleCount).forEach(function (profile, i) {
      grids[tab].appendChild(buildCard(profile, tab, i * 45));
    });
    if (window.lucide) lucide.createIcons({ nodes: [grids[tab]] });
    updateLoadMore(profiles.length);
  }

  function updateLoadMore(total) {
    const shown = Math.min(visibleCount, total);
    loadMoreWrap.hidden = total <= PAGE_SIZE;
    loadMoreBtn.hidden = shown >= total;
    loadMoreCount.textContent = 'Showing ' + shown + ' of ' + total;
  }

  loadMoreBtn.addEventListener('click', function () {
    const from = visibleCount;
    visibleCount += PAGE_SIZE;
    appendCards(currentTab, from);
    /* Keep keyboard users at the first new card. */
    const next = grids[currentTab].children[from];
    if (next) next.focus({ preventScroll: true });
  });

  /* ----------------------------------------------------------------
     Update badge counts + summary chips
  ---------------------------------------------------------------- */
  function updateBadgesAndCounts() {
    const tabKeys = {
      pending:  getKey(currentMode, 'pending'),
      accepted: getKey(currentMode, 'accepted'),
      rejected: getKey(currentMode, 'rejected'),
    };

    ['pending', 'accepted', 'rejected'].forEach(function (tab) {
      const n = (ALL_INTERESTS[tabKeys[tab]] || []).length;
      if (badges[tab]) badges[tab].textContent = n;
    });
  }

  /* ----------------------------------------------------------------
     Switch mode: Received ↔ Sent
  ---------------------------------------------------------------- */
  function setMode(mode) {
    currentMode = mode;
    visibleCount = PAGE_SIZE;

    btnReceived.classList.toggle('active', mode === 'received');
    btnReceived.setAttribute('aria-pressed', mode === 'received');
    btnSent.classList.toggle('active', mode === 'sent');
    btnSent.setAttribute('aria-pressed', mode === 'sent');

    /* Update empty-state copy */
    const isPending  = document.getElementById('emptyPendingMsg');
    const isAccepted = document.getElementById('emptyAcceptedMsg');
    const isRejected = document.getElementById('emptyRejectedMsg');

    if (mode === 'received') {
      if (isPending)  isPending.textContent  = 'You have no pending interest requests right now.';
      if (isAccepted) isAccepted.textContent = 'Accepted matches will appear here.';
      if (isRejected) isRejected.textContent = 'Declined requests will appear here.';
    } else {
      if (isPending)  isPending.textContent  = 'You haven\'t sent any interest requests yet.';
      if (isAccepted) isAccepted.textContent = 'Interests you sent that were accepted will appear here.';
      if (isRejected) isRejected.textContent = 'Interests you sent that were declined will appear here.';
    }

    updateBadgesAndCounts();
    renderTab(currentTab);
  }

  /* ----------------------------------------------------------------
     Switch active tab
  ---------------------------------------------------------------- */
  function setTab(tab) {
    currentTab = tab;
    visibleCount = PAGE_SIZE;

    Object.keys(tabs).forEach(function (t) {
      const isActive = t === tab;
      tabs[t].classList.toggle('active', isActive);
      tabs[t].setAttribute('aria-selected', isActive);
      if (panels[t]) {
        if (isActive) {
          panels[t].removeAttribute('hidden');
        } else {
          panels[t].setAttribute('hidden', '');
        }
      }
    });

    renderTab(tab);
  }

  /* ----------------------------------------------------------------
     Toast helper
  ---------------------------------------------------------------- */
  let toastTimer = null;

  function showToast(icon, msg) {
    if (!toastEl) return;
    toastIcon.textContent = icon;
    toastMsg.textContent  = msg;
    toastEl.classList.add('show');
    if (toastTimer) clearTimeout(toastTimer);
    toastTimer = setTimeout(function () {
      toastEl.classList.remove('show');
    }, 3000);
  }

  /* ----------------------------------------------------------------
     Simulate initial loading (skeleton → data)
  ---------------------------------------------------------------- */
  function initialLoad() {
    /* Skeletons are already visible in HTML for pending tab.
       Simulate a short API delay then render. */
    setTimeout(function () {
      if (skels.pending) skels.pending.style.display = 'none';
      updateBadgesAndCounts();
      renderTab('pending');
      if (window.lucide) lucide.createIcons();
    }, 700);
  }

  /* ----------------------------------------------------------------
     EVENT LISTENERS
  ---------------------------------------------------------------- */
  if (btnReceived) {
    btnReceived.addEventListener('click', function () { setMode('received'); });
  }
  if (btnSent) {
    btnSent.addEventListener('click', function () { setMode('sent'); });
  }

  Object.keys(tabs).forEach(function (t) {
    if (tabs[t]) {
      tabs[t].addEventListener('click', function () { setTab(t); });
    }
  });

  /* ----------------------------------------------------------------
     INIT
  ---------------------------------------------------------------- */
  function init() {
    if (window.lucide) lucide.createIcons();
    initialLoad();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }

})();
