(function ($) {
  $(window).on("elementor/frontend/init", function () {
    elementorFrontend.hooks.addAction(
      "frontend/element_ready/hello_world_widget_2.default",
      function ($scope) {
        $scope.find(".pa-heading-wrapper .title").on("click", function () {
          $scope.find(".pa-heading-wrapper .title").css("color", "red");
        });
      }
    );

  });
})(jQuery);
