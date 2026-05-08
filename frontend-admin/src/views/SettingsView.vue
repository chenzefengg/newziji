<template>
  <section class="admin-grid">
    <article class="panel-card">
      <div class="panel-head">
        <div>
          <p class="eyebrow">Roadmap</p>
          <h3>商城后台下一步</h3>
        </div>
      </div>
      <div class="stack-list">
        <div class="stack-item">
          <strong>用户体系</strong>
          <span>接入真实用户注册、登录、地址、优惠券、积分与会员等级</span>
        </div>
        <div class="stack-item">
          <strong>订单流转</strong>
          <span>补发货、收货、退款、售后、物流信息和订单状态更新接口</span>
        </div>
        <div class="stack-item">
          <strong>商品扩展</strong>
          <span>补 SKU、商品相册、品牌、规格、富文本详情和上下架状态</span>
        </div>
      </div>
    </article>

    <article class="panel-card">
      <div class="panel-head">
        <div>
          <p class="eyebrow">Tech Notes</p>
          <h3>当前技术架构</h3>
        </div>
      </div>
      <div class="stack-list">
        <div class="stack-item">
          <strong>前端</strong>
          <span>Vue 3 + TypeScript + Vue Router + Pinia + Axios</span>
        </div>
        <div class="stack-item">
          <strong>后端</strong>
          <span>PHP + MySQL，保留现有 Session 登录和商品图片上传逻辑</span>
        </div>
        <div class="stack-item">
          <strong>当前已接入</strong>
          <span>商品、分类、订单、用户概览、仪表盘统计</span>
        </div>
      </div>
    </article>
  </section>
</template>
